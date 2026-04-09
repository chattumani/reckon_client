@extends('reckon_product.layout')

@section('title', 'Human Resource & Compliance - GreyOrange')

@section('content')
<div class="container py-5">

  <!-- 🔸 Header -->
 <div class="text-center mb-5" data-aos="fade-up">
    <h1 class="fw-bold">
        {{ __('messages.hr_compliance_heading') }}
    </h1>

    <p class="lead text-muted">
        {{ __('messages.hr_compliance_description') }}
    </p>
</div>


  <!-- 🔸 HR Policies Section -->
  <section class="my-5">
    <h2 class="text-center fw-bold mb-4" data-aos="fade-up"> {{ __('messages.core_hr_policies') }}</h2>
    <div class="row g-4">
      @php
      $policies = [
        [ __('messages.equal_opportunity_policy'), __('messages.equal_opportunity_desc') ],
        [ __('messages.posh_implementation'), __('messages.posh_implementation_desc') ],
        [ __('messages.employee_conduct_policy'), __('messages.employee_conduct_desc') ],
        [ __('messages.leave_attendance_policy'), __('messages.leave_attendance_desc') ],
        [ __('messages.career_growth_policy'), __('messages.career_growth_desc') ],
    ];
      @endphp

      @foreach ($policies as $i => $p)
        <div class="col-md-4" data-aos="flip-left" data-aos-delay="{{ $i * 100 }}">
          <div class="card h-100 border-0 shadow-sm p-4 rounded-4 text-center">
            <i class="bi bi-people-fill display-5 text-success mb-3"></i>
            <h5 class="fw-bold">{{ $p[0] }}</h5>
            <p class="text-muted">{{ $p[1] }}</p>
          </div>
        </div>
      @endforeach
    </div>
  </section>

  <!-- 🔸 HR Announcements -->
  <section class="my-5" data-aos="fade-up">
    <div class="text-center">
        <h3 class="fw-bold mb-3">
            {{ __('messages.hr_announcements') }}
        </h3>

        <p class="text-muted">
            {{ __('messages.hr_announcements_description') }}
        </p>
    </div>
</section>

  <hr class="my-5">

  <!-- 🔸 Compliance Section -->
  <section class="my-5">
    <h2 class="text-center fw-bold mb-4" data-aos="fade-up">
        {{ __('messages.compliance_audit_heading') }}
    </h2>

    <p class="text-center text-muted mb-5" data-aos="fade-up">
        {{ __('messages.compliance_audit_description') }}
    </p>

    <div class="row g-4">
        @php
            $compliances = [
                [ __('messages.iso_27001_title'), __('messages.iso_27001_desc') ],
                [ __('messages.gdpr_title'), __('messages.gdpr_desc') ],
                [ __('messages.audits_title'), __('messages.audits_desc') ],
                [ __('messages.risk_mgmt_title'), __('messages.risk_mgmt_desc') ],
                [ __('messages.trust_transparency_title'), __('messages.trust_transparency_desc') ],
            ];
        @endphp

        @foreach ($compliances as $index => $item)
            <div class="col-md-4" data-aos="zoom-in" data-aos-delay="{{ $index * 100 }}">
                <div class="card h-100 border-0 shadow-sm text-center p-4 rounded-4">
                    <div class="mb-3">
                        <i class="bi bi-shield-check display-5 text-primary"></i>
                    </div>
                    <h5 class="fw-bold">{{ $item[0] }}</h5>
                    <p class="text-muted">{{ $item[1] }}</p>
                </div>
            </div>
        @endforeach
    </div>

    <div class="text-center mt-5" data-aos="fade-up">
        <p class="text-muted">
            {{ __('messages.compliance_footer_note') }}
        </p>
    </div>
</section>


</div>
@endsection
