<?php

namespace App\Http\Controllers;

use App\Models\Account;
use App\Mail\StatementOfAccountMail;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

class ManagementController extends Controller
{
    /**
     * Show SOA generation page
     */
    public function soaGeneration()
    {
        $accounts = $this->getAccountsForSOA();

        return view('soa.index', [
            'accounts' => $accounts
        ]);
    }

    /**
     * Generate and queue SOAs for all eligible accounts
     */
    public function generateAllSOAs()
    {
        $accounts = $this->getAccountsForSOA();

        foreach ($accounts as $account) {

            Log::info('Generating SOA', [
                'account_id'     => $account->id,
                'account_number' => $account->account_number,
                'email'          => $account->customer->email,
            ]);

            Mail::to($account->customer->email)
                ->queue(new StatementOfAccountMail($account));
        }

        return redirect()
            ->route('soa.index')
            ->with('status', 'All SOAs have been generated successfully.');
    }

    /**
     * Get accounts eligible for SOA
     */
    private function getAccountsForSOA()
    {
        return Account::with('customer')
            ->whereDay('start_date', Carbon::now()->addDays(10)->day)
            ->get();
    }
}
