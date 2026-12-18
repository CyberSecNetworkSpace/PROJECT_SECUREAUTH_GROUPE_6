<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Services\TotpService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Validation\Rules\Password;

class AuthController extends Controller
{
    public function __construct(private readonly TotpService $totp) {}
    public function showRegister() { return view('auth.register'); }
    public function showLogin() { return view('auth.login'); }
    public function register(Request $request)
    {
        $data = $request->validate(['prenom'=>['required','string','max:80'],'nom'=>['required','string','max:80'],'email'=>['required','email:rfc','max:255','unique:users,email'],'password'=>['required','confirmed',Password::min(10)->mixedCase()->numbers()]]);
        $user = User::create(['name'=>trim($data['prenom'].' '.$data['nom']),'prenom'=>$data['prenom'],'nom'=>$data['nom'],'email'=>strtolower($data['email']),'password'=>$data['password']]);
        Auth::login($user); $request->session()->regenerate(); $this->log($user,'inscription');
        return redirect()->route('dashboard')->with('success','Bienvenue dans SecureAuth.');
    }
    public function login(Request $request)
    {
        $data = $request->validate(['email'=>['required','email'],'password'=>['required']]); $key='login:'.strtolower($data['email']).'|'.$request->ip();
        if (RateLimiter::tooManyAttempts($key,5)) return back()->withErrors(['email'=>'Trop de tentatives. Réessayez dans '.RateLimiter::availableIn($key).' secondes.'])->onlyInput('email');
        $user=User::where('email',strtolower($data['email']))->first();
        if (!$user || !Hash::check($data['password'],$user->password)) { RateLimiter::hit($key,300); return back()->withErrors(['email'=>'Adresse e-mail ou mot de passe incorrect.'])->onlyInput('email'); }
        RateLimiter::clear($key);
        if ($user->two_factor_enabled) { $request->session()->put(['2fa:user_id'=>$user->id,'2fa:remember'=>(bool)$request->boolean('remember')]); return redirect()->route('2fa.challenge'); }
        Auth::login($user,$request->boolean('remember')); $request->session()->regenerate(); $this->log($user,'connexion'); return redirect()->intended(route('dashboard'));
    }
    public function challenge() { abort_unless(session()->has('2fa:user_id'),403); return view('auth.challenge'); }
    public function verifyChallenge(Request $request)
    {
        $request->validate(['code'=>['required','string','max:20']]); $user=User::findOrFail(session('2fa:user_id')); $key='2fa:'.$user->id.'|'.$request->ip();
        if (RateLimiter::tooManyAttempts($key,5)) return back()->withErrors(['code'=>'Compte temporairement protégé. Réessayez dans '.RateLimiter::availableIn($key).' secondes.']);
        $input=strtoupper(preg_replace('/\s+/','',$request->code)); $valid=preg_match('/^\d{6}$/',$input) && $this->totp->verify($user->two_factor_secret,$input,1);
        if (!$valid) { $backup=$user->backupCodes()->whereNull('used_at')->get()->first(fn($item)=>Hash::check($input,$item->code_hash)); if($backup){$backup->update(['used_at'=>now()]);$valid=true;} }
        if(!$valid){RateLimiter::hit($key,300);return back()->withErrors(['code'=>'Code invalide. Il vous reste '.max(0,5-RateLimiter::attempts($key)).' tentative(s).']);}
        RateLimiter::clear($key);
        if (isset($backup) && $user->backupCodes()->whereNull('used_at')->count() === 0) {
            $request->session()->put(['2fa:exhausted_user_id'=>$user->id, '2fa:remember'=>session('2fa:remember',false)]);
            return redirect()->route('2fa.backup-exhausted');
        }
        Auth::login($user,session('2fa:remember',false)); $request->session()->forget(['2fa:user_id','2fa:remember']); $request->session()->regenerate(); $this->log($user,'connexion_2fa'); return redirect()->intended(route('dashboard'))->with('success','Connexion sécurisée réussie.');
    }
    public function backupExhausted() { abort_unless(session()->has('2fa:exhausted_user_id'),403); return view('auth.backup-exhausted'); }
    public function regenerateAfterExhaustion(Request $request)
    {
        $request->validate(['password'=>['required']]);
        $user=User::findOrFail(session('2fa:exhausted_user_id'));
        abort_unless(Hash::check($request->password,$user->password),403,'Mot de passe incorrect.');
        $codes=$this->replaceBackupCodes($user);
        Auth::login($user,session('2fa:remember',false));
        $request->session()->forget(['2fa:user_id','2fa:remember','2fa:exhausted_user_id']);
        $request->session()->regenerate();
        $this->log($user,'regeneration_codes_secours');
        return view('auth.backup-codes',compact('codes'))->with('success','Nouveaux codes générés. Enregistrez-les avant de continuer.');
    }
    public function regenerateBackupCodes(Request $request)
    {
        $request->validate(['password'=>['required']]);
        abort_unless(Hash::check($request->password,$request->user()->password),403,'Mot de passe incorrect.');
        $codes=$this->replaceBackupCodes($request->user());
        $this->log($request->user(),'regeneration_codes_secours');
        return view('auth.backup-codes',compact('codes'))->with('success','Nouveaux codes générés.');
    }
    private function replaceBackupCodes(User $user): array
    {
        $user->backupCodes()->delete(); $codes=[];
        for($i=0;$i<8;$i++){ $plain=strtoupper(bin2hex(random_bytes(4))); $codes[]=$plain; $user->backupCodes()->create(['code_hash'=>Hash::make($plain)]); }
        return $codes;
    }
    public function setup() { return view('auth.setup-2fa'); }
    public function beginSetup(Request $request)
    {
        $request->validate(['password'=>['required']]); abort_unless(Hash::check($request->password,$request->user()->password),403,'Ré-authentification requise.'); $secret=$this->totp->generateSecret(); $request->session()->put('2fa:pending_secret',$secret); return redirect()->route('2fa.setup')->with('pending_secret',$secret);
    }
    public function confirmSetup(Request $request)
    {
        $request->validate(['code'=>['required','digits:6']]); $secret=session('2fa:pending_secret'); abort_unless($secret,419);
        if(!$this->totp->verify($secret,$request->code,1)) return back()->withErrors(['code'=>'Le code ne correspond pas. Vérifiez l’heure du téléphone.']);
        $user=$request->user(); $user->forceFill(['two_factor_secret'=>$secret,'two_factor_enabled'=>true,'two_factor_confirmed_at'=>now()])->save(); $codes=[];
        for($i=0;$i<8;$i++){ $plain=strtoupper(bin2hex(random_bytes(4)));$codes[]=$plain;$user->backupCodes()->create(['code_hash'=>Hash::make($plain)]); }
        $request->session()->forget('2fa:pending_secret'); return view('auth.backup-codes',compact('codes'))->with('success','Double authentification activée.');
    }
    public function disable(Request $request)
    {
        $request->validate(['password'=>['required']]); abort_unless(Hash::check($request->password,$request->user()->password),403,'Mot de passe incorrect.'); $user=$request->user(); $user->forceFill(['two_factor_secret'=>null,'two_factor_enabled'=>false,'two_factor_confirmed_at'=>null])->save(); $user->backupCodes()->delete(); return redirect()->route('dashboard')->with('success','Double authentification désactivée après ré-authentification.');
    }
    public function logout(Request $request) { $user=$request->user(); if($user)$this->log($user,'deconnexion'); Auth::logout();$request->session()->invalidate();$request->session()->regenerateToken();return redirect()->route('login'); }
    private function log(User $user,string $event):void { DB::table('login_logs')->insert(['user_id'=>$user->id,'event'=>$event,'ip_address'=>request()->ip(),'user_agent'=>substr((string)request()->userAgent(),0,500),'created_at'=>now(),'updated_at'=>now()]); }
}
