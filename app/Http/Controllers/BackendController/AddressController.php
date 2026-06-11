<?php

namespace App\Http\Controllers\BackendController;

use App\Http\Controllers\Controller;
use App\Models\Address;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AddressController extends Controller
{
    /**
     * Store / Update Address
     */
    public function store(
        Request $request
    ) {

        $request->validate([

            'first_name' =>
            'required',

            'email' =>
            'required|email',

            'phone' =>
            'required',

            'country' =>
            'required',

            'city' =>
            'required',

            'street' =>
            'required',

            'state' =>
            'required',

            'postal_code' =>
            'required',
        ]);

        /**
         * Existing Address
         */
        if (
            $request->address_id
        ) {

            $address =
                Address::where(
                    'id',
                    $request->address_id
                )
                ->where(
                    'user_id',
                    Auth::id()
                )
                ->first();

            if ($address) {

                $address->update([

                    'first_name' =>
                    $request
                        ->first_name,

                    'last_name' =>
                    $request
                        ->last_name,

                    'email' =>
                    $request
                        ->email,

                    'phone' =>
                    $request
                        ->phone,

                    'country' =>
                    $request
                        ->country,

                    'city' =>
                    $request
                        ->city,

                    'street' =>
                    $request
                        ->street,

                    'state' =>
                    $request
                        ->state,

                    'postal_code' =>
                    $request
                        ->postal_code,
                ]);
            }

        } else {

            /**
             * New Address
             */
            $address =
                Address::create([

                    'user_id' =>
                    Auth::id(),

                    'first_name' =>
                    $request
                        ->first_name,

                    'last_name' =>
                    $request
                        ->last_name,

                    'email' =>
                    $request
                        ->email,

                    'phone' =>
                    $request
                        ->phone,

                    'country' =>
                    $request
                        ->country,

                    'city' =>
                    $request
                        ->city,

                    'street' =>
                    $request
                        ->street,

                    'state' =>
                    $request
                        ->state,

                    'postal_code' =>
                    $request
                        ->postal_code,
                ]);
        }

        return response()->json([

            'success' => true,

            'message' =>
            'Address saved successfully',

            'address_id' =>
            $address->id,
        ]);
    }

    /**
     * Delete Address
     */
    public function destroy($id)
    {
        $address =
            Address::where(
                'id',
                $id
            )
            ->where(
                'user_id',
                Auth::id()
            )
            ->firstOrFail();

        $address->delete();

        return back()->with(
            'success',
            'Address deleted successfully!'
        );
    }
}