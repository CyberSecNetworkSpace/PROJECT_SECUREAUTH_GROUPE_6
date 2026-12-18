<?php
namespace Tests\Unit;
use App\Services\TotpService;
use PHPUnit\Framework\TestCase;
class TotpServiceTest extends TestCase
{
    public function test_rfc_6238_sha1_vectors():void
    {
        $service=new TotpService();$secret='GEZDGNBVGY3TQOJQGEZDGNBVGY3TQOJQ';
        $vectors=[59=>'94287082',1111111109=>'07081804',1111111111=>'14050471',1234567890=>'89005924',2000000000=>'69279037',20000000000=>'65353130'];
        foreach($vectors as $timestamp=>$expected){$this->assertSame(substr($expected,-6),$service->code($secret,$timestamp));}
    }
    public function test_window_accepts_adjacent_period():void{$service=new TotpService();$secret=$service->generateSecret();$this->assertTrue($service->verify($secret,$service->code($secret,time()-30),1));}
}
