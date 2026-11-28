@extends('admin.layouts.master')
@section('title', 'Reports & Analytics')
@section('adminContent')
<main class="pf-admin-page" style="max-width:1480px">
  <div style="display:flex;align-items:flex-start;justify-content:space-between;gap:20px;flex-wrap:wrap;margin-bottom:24px">
    <div>
      <div style="color:#f46226;font-size:11px;font-weight:800;letter-spacing:.12em">INSIGHTS / PERFORMANCE</div>
      <h1 style="font-size:29px;font-weight:800;margin:7px 0;color:#16163f">Reports & Analytics</h1>
      <p style="font-size:13px;color:#777f91;margin:0">Donation performance, campaigns and programme overview</p>
    </div>
  </div>

  <form method="GET" action="{{ route('admin.reports.index') }}" style="background:white;border:1px solid #e9eaf0;border-radius:12px;padding:20px;display:flex;align-items:end;flex-wrap:wrap;gap:14px;margin-bottom:20px">
    <label style="display:flex;flex-direction:column;gap:7px;font-size:12px;font-weight:700;color:#576077">From
      <input name="from" type="date" value="{{ $from }}" required style="border:1px solid #e2e5ec;border-radius:7px;padding:10px;font-size:13px">
    </label>
    <label style="display:flex;flex-direction:column;gap:7px;font-size:12px;font-weight:700;color:#576077">To
      <input name="to" type="date" value="{{ $to }}" required style="border:1px solid #e2e5ec;border-radius:7px;padding:10px;font-size:13px">
    </label>
    <button type="submit" style="background:#f46226;color:white;border:0;border-radius:7px;padding:11px 21px;font-weight:800;font-size:12px;cursor:pointer">Apply filters</button>
    <a href="{{ route('admin.reports.index') }}" style="font-size:12px;color:#565f73;padding:11px;text-decoration:none">Reset</a>
  </form>

  @php
    $cards = [
      ['label'=>'Completed Donations','value'=>number_format($summary['donations']),'icon'=>'fa-hand-holding-heart'],
      ['label'=>'Donation Amount','value'=>'₹'.number_format($summary['amount'],2),'icon'=>'fa-indian-rupee-sign'],
      ['label'=>'Registered Donors','value'=>number_format($summary['donors']),'icon'=>'fa-users'],
      ['label'=>'Volunteers','value'=>number_format($summary['volunteers']),'icon'=>'fa-people-group'],
      ['label'=>'Campaigns','value'=>number_format($summary['campaigns']),'icon'=>'fa-bullhorn'],
      ['label'=>'Projects','value'=>number_format($summary['projects']),'icon'=>'fa-diagram-project'],
    ];
  @endphp
  <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(195px,1fr));gap:15px;margin-bottom:23px">
    @foreach($cards as $card)
      <div style="background:white;padding:22px;border:1px solid #e9eaf0;border-radius:12px;box-shadow:0 4px 20px #20234008">
        <div style="display:flex;align-items:center;justify-content:space-between;color:#777f91;font-size:12px;font-weight:700">
          {{ $card['label'] }} <i class="fa-solid {{ $card['icon'] }}" style="color:#f46226"></i>
        </div>
        <div style="font-weight:800;color:#16163f;font-size:25px;letter-spacing:-.03em;margin-top:19px;overflow-wrap:anywhere">{{ $card['value'] }}</div>
      </div>
    @endforeach
  </div>

  <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(min(100%,400px),1fr));gap:18px">
    <section style="background:white;border:1px solid #e9eaf0;border-radius:12px;overflow:hidden">
      <h2 style="padding:20px 22px;margin:0;font-size:17px;font-weight:800;color:#16163f;border-bottom:1px solid #eef0f4">Monthly Donations</h2>
      <div style="overflow-x:auto">
        <table style="width:100%;border-collapse:collapse;font-size:12px">
          <thead><tr style="background:#f8f9fc;color:#717b8a"><th style="padding:13px;text-align:left">Month</th><th style="padding:13px;text-align:right">Donations</th><th style="padding:13px;text-align:right">Amount</th></tr></thead>
          <tbody>
            @forelse($monthly as $record)
              <tr style="border-top:1px solid #f0f1f5"><td style="padding:13px">{{ $record->period }}</td><td style="padding:13px;text-align:right">{{ number_format($record->total) }}</td><td style="padding:13px;text-align:right">₹{{ number_format($record->amount, 2) }}</td></tr>
            @empty
              <tr><td colspan="3" style="padding:28px;text-align:center;color:#858e9f">No completed donations for this date range.</td></tr>
            @endforelse
          </tbody>
        </table>
      </div>
    </section>
    <section style="background:white;border:1px solid #e9eaf0;border-radius:12px;overflow:hidden">
      <h2 style="padding:20px 22px;margin:0;font-size:17px;font-weight:800;color:#16163f;border-bottom:1px solid #eef0f4">Donation Campaigns</h2>
      <div style="overflow-x:auto">
        <table style="width:100%;border-collapse:collapse;font-size:12px">
          <thead><tr style="background:#f8f9fc;color:#717b8a"><th style="padding:13px;text-align:left">Campaign</th><th style="padding:13px;text-align:right">Donations</th><th style="padding:13px;text-align:right">Amount</th></tr></thead>
          <tbody>
            @forelse($campaigns as $record)
              <tr style="border-top:1px solid #f0f1f5"><td style="padding:13px">{{ $record->campaign_name }}</td><td style="padding:13px;text-align:right">{{ number_format($record->total) }}</td><td style="padding:13px;text-align:right">₹{{ number_format($record->amount, 2) }}</td></tr>
            @empty
              <tr><td colspan="3" style="padding:28px;text-align:center;color:#858e9f">No campaign donation records yet.</td></tr>
            @endforelse
          </tbody>
        </table>
      </div>
    </section>
  </div>
  <p style="font-size:11px;color:#939bad;margin-top:20px">Donation totals are filtered by the selected dates. Registered donor, volunteer, campaign and project counts reflect the entire database. Demo payment processing remains disabled.</p>
</main>
@endsection
