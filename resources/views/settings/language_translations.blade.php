@extends('layouts.main')

@section('title')
    {{ __('Edit Translations') }}
@endsection

@section('page-title')
    <div class="page-title">
        <div class="row">
            <div class="col-12 col-md-6 order-md-1 order-last">
                <h4>@yield('title')</h4>
            </div>
            <div class="col-12 col-md-6 order-md-2 order-first text-end">
                <a href="{{ route('language.index') }}" class="btn btn-secondary btn-sm">{{ __('Back') }}</a>
            </div>
        </div>
    </div>
@endsection

@section('content')
    <section class="section">
        <div class="card">
            <div class="card-header">
                <div class="divider">
                    <div class="divider-text">
                        <h4>{{ $language->name }} ({{ $language->code }}) — {{ strtoupper($type) }}</h4>
                    </div>
                </div>
            </div>

            <div class="card-content">
                <div class="card-body">
                    @if ($errors->any())
                        <div class="alert alert-danger">
                            <ul class="mb-0">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <form method="POST" action="{{ route('language.translations.save', ['id' => $language->id]) }}">
                        @csrf
                        <input type="hidden" name="type" value="{{ $type }}">

                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <div class="small text-muted">{{ __('Tip: Empty keys appear first') }}</div>
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" id="showOnlyEmpty">
                                <label class="form-check-label" for="showOnlyEmpty">{{ __('Show only empty') }}</label>
                            </div>
                        </div>

                        <div class="row g-3" id="translationsGrid">
                            @php 
                                $missing = [];
                                $filled = [];
                                foreach ($translations as $k => $v) {
                                    $val = is_string($v) ? $v : json_encode($v);
                                    if (trim((string)$val) === '') {
                                        $missing[$k] = $val;
                                    } else {
                                        $filled[$k] = $val;
                                    }
                                }
                                ksort($filled);
                                ksort($missing);
                                $sorted = $missing + $filled;
                            @endphp
                            @forelse($sorted as $key => $value)
                                @php $isEmpty = trim((string)$value) === ''; @endphp
                                <div class="col-md-6 translation-row {{ $isEmpty ? 'is-empty' : '' }}">
                                    <div class="form-group">
                                        <label class="form-label">{{ $key }}</label>
                                        <input type="text" class="form-control" name="translations[{{ $key }}]" value="{{ $value }}">
                                    </div>
                                </div>
                            @empty
                                <div class="col-12">
                                    <div class="alert alert-info">{{ __('No keys found.') }}</div>
                                </div>
                            @endforelse
                        </div>

                        <div class="mt-3">
                            <button type="submit" class="btn btn-primary">{{ __('Save') }}</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </section>
@endsection

@section('script')
    <script>
        (function(){
            const toggle = document.getElementById('showOnlyEmpty');
            if(!toggle) return;
            const grid = document.getElementById('translationsGrid');
            const applyFilter = () => {
                const onlyEmpty = toggle.checked;
                const rows = grid.querySelectorAll('.translation-row');
                rows.forEach(row => {
                    if(!onlyEmpty){
                        row.classList.remove('d-none');
                        return;
                    }
                    if(row.classList.contains('is-empty')){
                        row.classList.remove('d-none');
                    } else {
                        row.classList.add('d-none');
                    }
                });
            };
            toggle.addEventListener('change', applyFilter);
        })();
    </script>
@endsection
