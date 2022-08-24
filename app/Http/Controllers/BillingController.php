<?php

namespace App\Http\Controllers;

use App\Models\Billing;
use Illuminate\Http\Request;

class BillingController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        //
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\Billing  $billing
     * @return \Illuminate\Http\Response
     */
    public function show(Billing $billing)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\Billing  $billing
     * @return \Illuminate\Http\Response
     */
    public function edit(Billing $billing)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\Billing  $billing
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, Billing $billing)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\Billing  $billing
     * @return \Illuminate\Http\Response
     */
    public function destroy(Billing $billing)
    {
        $this->authorize('delete', $billing);

        $user = $billing->billReceiver;
        $user->accounts = json_decode($user->accounts);

        // Restar dinero al usuario
        if ($user->accounts->bank >= $billing->amount) { //Tiene dinero en el banco para pagar
            $user->accounts->bank -= $billing->amount;
        } else if ($user->accounts->money >= $billing->amount) { //No tiene dinero en banco pero si en mano
            $user->accounts->money -= $billing->amount;
        } else { //No tiene ni dinero en banco ni en mano
            return back()->with('error', [
                'message' => "No tienes suficiente dinero para pagar la factura"
            ]);
        }
        
        $user->accounts = json_encode($user->accounts);
        $user->save();

        $billing->delete();
        
        return back();
    }
}
