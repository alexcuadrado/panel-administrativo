<?php

namespace Tests\Feature;

use Tests\TestCase;
use App\Models\User;
use App\Models\Billing;
use Illuminate\Support\Facades\Log;
use Illuminate\Foundation\Testing\WithFaker;
use Illuminate\Foundation\Testing\RefreshDatabase;

class BillingControllerTest extends TestCase
{
    /**
     * A basic feature test example.
     *
     * @return void
     */
    public function test_user_can_pay_her_billings_with_bank()
    {
        $this->withoutExceptionHandling();

        $user = User::where('nombresteam','thewapster')->first();

        $billing = Billing::create(['identifier' => 'dc6a9f2782e931cb625ccb2c303db62e3f458a8f',
            'sender' => '4f87461540c04408485c8debb7f2856a16a91f98', 'target_type' => 'society',
            'target' => 'society_mechanic', 'label' => 'Mecanico', 'amount' => json_decode($user->accounts)->bank
        ]);

        $money = json_decode($user->accounts)->bank;

        $this->assertDatabaseHas('billing', [
            'id' => $billing->id,
            'identifier' => $billing->identifier,
            'sender' => $billing->sender,
            'target_type' => $billing->target_type,
            'target' => $billing->target,
            'label' => $billing->label,
            'amount' => $billing->amount
        ]);

        $this->actingAs($user)->get(route('dashboard'));

        $response = $this->actingAs($user)->delete(route('billings.destroy',$billing->id));

        $response->assertRedirect(route('dashboard'));

        $this->assertDatabaseMissing('billing', [
            'id' => $billing->id,
            'identifier' => $billing->identifier,
            'sender' => $billing->sender,
            'target_type' => $billing->target_type,
            'target' => $billing->target,
            'label' => $billing->label,
            'amount' => $billing->amount
        ]);

        $this->assertEquals($money, json_decode($user->accounts)->bank + $billing->amout);

        $user->accounts = json_decode($user->accounts);
        
        $user->accounts->bank = $money;
        
        $user->accounts = json_encode($user->accounts);

        User::where('identifier', $user->identifier)->update(['accounts' => $user->accounts]);
    }

    public function test_user_can_pay_her_billings_with_money()
    {
        $this->withoutExceptionHandling();

        $user = User::where('nombresteam','thewapster')->first();

        $billing = Billing::create(['identifier' => 'dc6a9f2782e931cb625ccb2c303db62e3f458a8f',
            'sender' => '4f87461540c04408485c8debb7f2856a16a91f98', 'target_type' => 'society',
            'target' => 'society_mechanic', 'label' => 'Mecanico', 'amount' => json_decode($user->accounts)->money
        ]);

        $cash = json_decode($user->accounts)->money;

        $this->assertDatabaseHas('billing', [
            'id' => $billing->id,
            'identifier' => $billing->identifier,
            'sender' => $billing->sender,
            'target_type' => $billing->target_type,
            'target' => $billing->target,
            'label' => $billing->label,
            'amount' => $billing->amount
        ]);

        $this->actingAs($user)->get(route('dashboard'));

        $response = $this->actingAs($user)->delete(route('billings.destroy',$billing->id));

        $response->assertRedirect(route('dashboard'));

        $this->assertDatabaseMissing('billing', [
            'id' => $billing->id,
            'identifier' => $billing->identifier,
            'sender' => $billing->sender,
            'target_type' => $billing->target_type,
            'target' => $billing->target,
            'label' => $billing->label,
            'amount' => $billing->amount
        ]);

        $this->assertEquals($cash, json_decode($user->accounts)->money + $billing->amout);

        $user->accounts = json_decode($user->accounts);
        
        $user->accounts->money = $cash;
        
        $user->accounts = json_encode($user->accounts);

        User::where('identifier', $user->identifier)->update(['accounts' => $user->accounts]);
    }

    public function test_user_can_not_pay_other_user_billing()
    {
        // $this->withoutExceptionHandling();

        $user = User::where('nombresteam','thewapster')->first();

        $userBilling = User::where('nombresteam', 'valco')->first();

        $billing = Billing::create(['identifier' => $userBilling->identifier,
            'sender' => '4f87461540c04408485c8debb7f2856a16a91f98', 'target_type' => 'society',
            'target' => 'society_mechanic', 'label' => 'Mecanico', 'amount' => 1000000
        ]);

        $money = json_decode($user->accounts)->bank + json_decode($user->accounts)->money;

        $this->assertDatabaseHas('billing', [
            'id' => $billing->id,
            'identifier' => $billing->identifier,
            'sender' => $billing->sender,
            'target_type' => $billing->target_type,
            'target' => $billing->target,
            'label' => $billing->label,
            'amount' => $billing->amount
        ]);

        $response = $this->actingAs($user)->delete(route('billings.destroy',$billing->id));

        $response->assertStatus(403);

        $this->assertEquals($money, json_decode($user->accounts)->bank + json_decode($user->accounts)->money);

        $this->assertDatabaseHas('billing', [
            'id' => $billing->id,
            'identifier' => $billing->identifier,
            'sender' => $billing->sender,
            'target_type' => $billing->target_type,
            'target' => $billing->target,
            'label' => $billing->label,
            'amount' => $billing->amount
        ]);

        Billing::where('id', $billing->id)->delete();

        $this->assertDatabaseMissing('billing', [
            'id' => $billing->id,
            'identifier' => $billing->identifier,
            'sender' => $billing->sender,
            'target_type' => $billing->target_type,
            'target' => $billing->target,
            'label' => $billing->label,
            'amount' => $billing->amount
        ]);
    }

    public function test_user_can_not_pay_billing_when_they_do_not_have_enough_money()
    {
        $user = User::where('nombresteam','thewapster')->first();

        $billing = Billing::create(['identifier' => 'dc6a9f2782e931cb625ccb2c303db62e3f458a8f',
            'sender' => '4f87461540c04408485c8debb7f2856a16a91f98', 'target_type' => 'society',
            'target' => 'society_mechanic', 'label' => 'Mecanico', 'amount' => json_decode($user->accounts)->bank
                                                                                + json_decode($user->accounts)->money + 1
        ]);

        $response = $this->actingAs($user)->delete(route('billings.destroy', $billing->id));

        $response->assertSessionHas('error');

        Billing::where('id', $billing->id)->delete();
    }
}
