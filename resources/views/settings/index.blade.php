@extends('layouts.app')

@section('title', 'Settings')

@section('content')
<div class="mb-4">
    <h1 class="h3 fw-bold mb-1">Settings</h1>
    <p class="text-muted mb-0">Customize your quit plan and cost calculations</p>
</div>

<div class="row">
    <div class="col-lg-6">
        <div class="card p-4">
            <h5 class="fw-bold mb-1">
                <i class="bi bi-currency-dollar text-success me-2"></i>Cigarette Cost
            </h5>
            <p class="text-muted small mb-4">
                We use this to calculate how much money you're saving. Check your local price!
            </p>

            @if($errors->any())
                <div class="alert alert-danger">
                    <ul class="mb-0 ps-3">
                        @foreach($errors->all() as $error)
                            <li class="small">{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form method="POST" action="{{ route('settings.update') }}">
                @csrf

                <div class="mb-4">
                    <label for="price_per_pack" class="form-label fw-semibold">
                        Price per pack ($)
                    </label>
                    <div class="input-group">
                        <span class="input-group-text">$</span>
                        <input type="number"
                               id="price_per_pack"
                               name="price_per_pack"
                               class="form-control @error('price_per_pack') is-invalid @enderror"
                               step="0.01"
                               min="0.01"
                               max="999.99"
                               value="{{ old('price_per_pack', $setting?->price_per_pack ?? '12.50') }}"
                               placeholder="12.50"
                               required>
                        @error('price_per_pack')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="form-text">The price you typically pay for one pack</div>
                </div>

                <div class="mb-4">
                    <label for="cigarettes_per_pack" class="form-label fw-semibold">
                        Cigarettes per pack
                    </label>
                    <input type="number"
                           id="cigarettes_per_pack"
                           name="cigarettes_per_pack"
                           class="form-control @error('cigarettes_per_pack') is-invalid @enderror"
                           min="1"
                           max="100"
                           value="{{ old('cigarettes_per_pack', $setting?->cigarettes_per_pack ?? 20) }}"
                           placeholder="20"
                           required>
                    @error('cigarettes_per_pack')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                    <div class="form-text">Standard packs have 20; some have 25</div>
                </div>

                <!-- Live cost preview -->
                <div class="alert alert-info small py-2 mb-4" id="costPreview">
                    <i class="bi bi-calculator me-1"></i>
                    Cost per cigarette: <strong id="perCigCost">$0.63</strong>
                </div>

                <button type="submit" class="btn btn-primary w-100">
                    <i class="bi bi-check-circle me-2"></i>Save Settings
                </button>
            </form>
        </div>
    </div>

    <div class="col-lg-6 mt-4 mt-lg-0">
        <div class="card p-4 bg-primary bg-opacity-10 border-primary border-opacity-25">
            <h5 class="fw-bold mb-3"><i class="bi bi-lightbulb me-2 text-warning"></i>Why this matters</h5>
            <ul class="list-unstyled mb-0">
                <li class="mb-2">💰 <strong>See real savings</strong> — your dashboard shows exactly how much money you've saved</li>
                <li class="mb-2">📊 <strong>Better motivation</strong> — financial tracking is one of the most powerful quit tools</li>
                <li class="mb-2">🎯 <strong>Goal setting</strong> — set a savings goal and track progress toward it</li>
            </ul>
        </div>

        <div class="card p-4 mt-4">
            <h5 class="fw-bold mb-3"><i class="bi bi-piggy-bank me-2 text-success"></i>Savings calculator</h5>
            <p class="text-muted small">If you smoked <strong>1 pack a day</strong> and quit, you could save:</p>
            <div class="row text-center g-3" id="savingsCalc">
                <div class="col-4">
                    <div class="fw-bold h5 text-success" id="weekSaving">$87.50</div>
                    <div class="small text-muted">per week</div>
                </div>
                <div class="col-4">
                    <div class="fw-bold h5 text-success" id="monthSaving">$375</div>
                    <div class="small text-muted">per month</div>
                </div>
                <div class="col-4">
                    <div class="fw-bold h5 text-success" id="yearSaving">$4,563</div>
                    <div class="small text-muted">per year</div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    const priceInput = document.getElementById('price_per_pack');
    const packInput = document.getElementById('cigarettes_per_pack');
    const perCigCost = document.getElementById('perCigCost');
    const weekSaving = document.getElementById('weekSaving');
    const monthSaving = document.getElementById('monthSaving');
    const yearSaving = document.getElementById('yearSaving');

    function updateCalculations() {
        const price = parseFloat(priceInput.value) || 0;
        const perPack = parseInt(packInput.value) || 1;

        const perCig = price / perPack;
        perCigCost.textContent = '$' + perCig.toFixed(3);

        // Per pack per day projections
        weekSaving.textContent = '$' + (price * 7).toFixed(2);
        monthSaving.textContent = '$' + (price * 30).toFixed(0);
        yearSaving.textContent = '$' + (price * 365).toFixed(0);
    }

    priceInput.addEventListener('input', updateCalculations);
    packInput.addEventListener('input', updateCalculations);

    // Init
    updateCalculations();
</script>
@endpush
