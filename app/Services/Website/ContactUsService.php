<?php

namespace App\Services\Website;

use App\Models\ContactUs;
use Illuminate\Support\Facades\DB;

class ContactUsService
{
    public function store($data)
    {
        DB::beginTransaction();
 
        try {
            // Create the ContactUs
            ContactUs::create($data);

            DB::commit();

            return true;
        } catch (\Exception $e) {

            DB::rollBack();

            throw $e;
        }
    }
}
