@extends('layouts.materialized')

@section('title', 'Edit Transaksi')

@section('header-script')
    @include('pages.finance._form-style')
@endsection

@section('footer-script')
    @include('pages.finance._form-script')
@endsection

@section('content')

        <!--breadcrumbs start-->
        <div id="breadcrumbs-wrapper">
          <div class="container">
            <div class="row">
              <div class="col s12">
                <h5 class="breadcrumbs-title">Edit Transaksi</h5>
                <ol class="breadcrumbs">
                    <li><a href="/" class="cyan-text">Dashboard</a></li>
                    <li><a href="{{ route('keuangan.index') }}">Keuangan</a></li>
                    <li class="active">Edit</li>
                </ol>
              </div>
            </div>
          </div>
        </div>
        <!--breadcrumbs end-->


        <!--start container-->
        <div class="container" style="margin-bottom: 25px">
            <div class="section">
                @include('pages.finance._form', [
                    'action'      => route('keuangan.update', $transaction->id),
                    'method'      => 'PUT',
                    'submitLabel' => 'Perbarui Transaksi',
                ])
            </div>
        </div>

@endsection
