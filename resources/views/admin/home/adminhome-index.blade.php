@extends('layouts.admin.app')
@section('content')
    <p style="font-size: 100px">TES</p>
    <div class="col-12">
        <div class="card rounded-4">
            <div class="card-body">
                <div class="d-flex gap-3 align-items-center p-1">
                    <div class="ml-auto">
                        <a href="/logout">
                            <i class="fa-light fa-arrow-right-from-bracket fa-2xl " style="color: #33b0f3"></i>
                        </a>
                    </div>
                    <div>
                        <p class="mb-0 " style="font-size: 20px; color: #33b0f3">log out</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
