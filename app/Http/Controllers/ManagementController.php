<?php


namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Account;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

class ManagementController extends Controller
{
    public function soaGeneration()
    {
        $accounts = $this->getAccountsForSOA();

        return view('soa.index', [
            'accounts' => $accounts
        ]);
    }

    public function generateAllSOAs()
    {
        $accounts = $this->getAccountsForSOA();

        foreach ($accounts as $account) {
            Log::info("Generating SOA for Account ID: {$account->id}, Account Number: {$account->account_number}");

            $mail = new \App\Mail\StatementOfAccountMail($account);

            // Using `Mail::later` to send the email after a 5-second delay
            Mail::to($account->customer->email)
                ->later(now()->addSeconds(5), $mail);
        }

        return redirect()->route('soa.index')->with('status', 'All SOAs have been generated successfully.');
    }

    private function getAccountsForSOA()
    {
        return Account::whereDay('start_date', 20)->get();
        // return Account::whereDay('start_date', \Carbon\Carbon::now()->addDays(10)->day)->get();
    }
}


//namespace App\Http\Controllers;

//use App\Models\Account;
//use App\Mail\StatementOfAccountMail;
//use Carbon\Carbon;
//use Illuminate\Http\Request;
//use Illuminate\Support\Facades\Log;
//use Illuminate\Support\Facades\Mail;

//class ManagementController extends Controller
//{
    /**
     * Show SOA generation page
     */
    //public function soaGeneration()
    //{
        //$accounts = $this->getAccountsForSOA();

        //return view('soa.index', [
          //  'accounts' => $accounts
      //  ]);
    //}

    /**
     * Generate and queue SOAs for all eligible accounts
     */
    //public function generateAllSOAs()
   // {
  //      $accounts = $this->getAccountsForSOA();

//        foreach ($accounts as $account) {

        //    Log::info('Generating SOA', [
      //          'account_id'     => $account->id,
    //            'account_number' => $account->account_number,
  //              'email'          => $account->customer->email,
//            ]);

    //        Mail::to($account->customer->email)
   //             ->queue(new StatementOfAccountMail($account));
 //       }

        //return redirect()
        //    ->route('soa.index')
      //      ->with('status', 'All SOAs have been generated successfully.');
    //}

    /**
     * Get accounts eligible for SOA
     */
    //private function getAccountsForSOA()
    //{
        //return Account::with('customer')
      //      ->whereDay('start_date', Carbon::now()->addDays(10)->day)
    //        ->get();
  //  }
//}
