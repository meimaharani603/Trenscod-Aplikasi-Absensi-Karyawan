<?php

namespace App\Http\Controllers\Employee\Salary;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;


class InvoiceController extends Controller
{
    public function Invoice()
    {
      return view('employee.salary.invoice_pdf');
    }
}
