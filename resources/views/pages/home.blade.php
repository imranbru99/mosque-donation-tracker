@extends('layouts.app')

@section('title', 'Sadaqabox')

@section('content')
<section class="hero">
    <div class="wrap hero-inner">
        <p class="eyebrow">Islam</p>
        <h1>Sadaqabox</h1>
        <p>Sadaqabox records a gift to a masjid fund, the amount, the purpose, and the receipt number the treasurer issued.</p>
        <p>3 December 2026 is 23 Jumada al-Thani 1448 on the Umm al-Qura table published by Islamic Relief, and Rajab begins around 10 December. Ramadan 1447 was kept in February and March 2026. Ramadan 1448 is expected to start on the evening of 7 February 2027, still subject to local moon sighting. Prayer times follow the method a city actually uses: Umm al-Qura, Muslim World League, ISNA, Egyptian, or Karachi.</p>
        <div class="hero-ctas"><a class="btn btn-primary" href="/admin">Open Donations</a></div>
        <ul><li><strong>Donor</strong> — recorded on each donations row.</li><li><strong>Given</strong> — recorded on each donations row.</li><li><strong>Amount</strong> — recorded on each donations row.</li><li><strong>Purpose</strong> — recorded on each donations row.</li><li><strong>Receipt</strong> — recorded on each donations row.</li><li><strong>Receipt sent</strong> — recorded on each donations row.</li><li><strong>Note</strong> — recorded on each donations row.</li></ul>
    </div>
</section>
@endsection
