
<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Struktur Organisasi HMTI FT UNAND
        </h2>
    </x-slot>

    <style>
        .org-page {
            color: #1e293b;
        }

        .org-banner {
            background: linear-gradient(135deg, #172554, #1e40af);
            color: white;
            padding: 28px;
            border-radius: 14px;
            margin-bottom: 25px;
        }

        .org-actions {
            display: flex;
            gap: 12px;
            flex-wrap: wrap;
            margin-bottom: 30px;
        }

        .org-actions a {
            padding: 10px 17px;
            border-radius: 8px;
            font-size: 14px;
            font-weight: 600;
            text-decoration: none;
        }

        .btn-manage {
            background: white;
            color: #1d4ed8;
            border: 1px solid #1d4ed8;
        }

        .btn-add {
            background: #1d4ed8;
            color: white;
        }

        .org-section-title {
            font-size: 19px;
            font-weight: 700;
            color: #172554;
            border-left: 5px solid #dc2626;
            padding-left: 12px;
            margin-bottom: 25px;
        }

        /* AREA BAGAN */
        .org-chart {
            min-width: 1050px;
            padding: 30px 10px 35px;
        }

        /* KARTU UMUM */
        .org-card {
            background: white;
            border: 1px solid #dbe3ef;
            border-radius: 12px;
            padding: 15px 12px;
            text-align: center;
            box-shadow: 0 3px 9px rgba(15, 23, 42, .07);
            width: 100%;
            position: relative;
            z-index: 2;
        }

        .org-card.chair,
        .org-card.vice,
        .org-card.secretary,
        .org-card.treasurer {
            border-top: 5px solid #dc2626;
        }

        .org-card.unit-head {
            border-top: 4px solid #2563eb;
        }

        .org-card.unit-secretary {
            border-top: 3px solid #64748b;
        }

        .org-position {
            font-size: 12px;
            font-weight: 700;
            color: #64748b;
            margin-bottom: 7px;
        }

        .org-name {
            font-size: 15px;
            font-weight: 700;
            color: #172554;
            overflow-wrap: anywhere;
        }

        .org-empty {
            font-size: 12px;
            color: #94a3b8;
            font-style: italic;
        }

        /* HIERARKI KETUA DAN WAKIL */
        .org-leadership {
            position: relative;
            width: 850px;
            height: 185px;
            margin: 0 auto;
        }

        .org-leadership .chair {
            position: absolute;
            width: 310px;
            left: 50%;
            top: 0;
            transform: translateX(-50%);
        }

        .org-leadership .vice {
            position: absolute;
            width: 280px;
            left: calc(50% + 170px);
            top: 75px;
        }

        /* GARIS DARI KETUA KE WAKIL */
        .org-leadership::after {
            content: "";
            position: absolute;
            top: 100px;
            left: calc(50% + 155px);
            width: 15px;
            height: 2px;
            background: #94a3b8;
            z-index: 1;
        }

        /* AREA SEKRETARIS DAN BENDAHARA */
        .org-core-structure {
            position: relative;
            width: 850px;
            margin: 0 auto;
            padding-top: 35px;
        }

        /* GARIS VERTIKAL DARI KETUA */
        .org-core-structure::before {
            content: "";
            position: absolute;
            width: 2px;
            height: 35px;
            background: #94a3b8;
            top: 0;
            left: 50%;
        }

        /* GARIS HORIZONTAL SEKRETARIS DAN BENDAHARA */
        .org-core-horizontal {
            position: absolute;
            height: 2px;
            width: 300px;
            background: #94a3b8;
            top: 35px;
            left: 50%;
            transform: translateX(-50%);
        }

        .org-core-cards {
            display: flex;
            justify-content: center;
            gap: 35px;
            position: relative;
        }

        .org-core-column {
            width: 280px;
            position: relative;
            padding-top: 30px;
        }

        .org-core-column::before {
            content: "";
            position: absolute;
            height: 30px;
            width: 2px;
            background: #94a3b8;
            top: 0;
            left: 50%;
        }

        /* GARIS MENUJU UNIT ORGANISASI */
        .org-units-connector {
            position: relative;
            width: 100%;
            height: 65px;
        }

        .org-units-connector::before {
            content: "";
            position: absolute;
            width: 2px;
            height: 30px;
            background: #94a3b8;
            top: 0;
            left: 50%;
        }

        .org-units-connector::after {
            content: "";
            position: absolute;
            height: 2px;
            width: 100%;
            background: #94a3b8;
            bottom: 0;
            left: 0;
        }

        /* ENAM UNIT ORGANISASI */
        .org-unit-grid {
            display: grid;
            grid-template-columns: repeat(6, minmax(135px, 1fr));
            gap: 12px;
        }

        .org-unit-column {
            display: flex;
            flex-direction: column;
            align-items: center;
            position: relative;
        }

        .org-unit-column::before {
            content: "";
            width: 2px;
            height: 25px;
            background: #94a3b8;
            position: absolute;
            top: -25px;
        }

        .org-unit-title {
            width: 100%;
            min-height: 65px;
            background: #eff6ff;
            border: 1px solid #bfdbfe;
            border-left: 4px solid #2563eb;
            border-radius: 9px;
            padding: 11px 8px;
            color: #1e3a8a;
            font-size: 12px;
            font-weight: 700;
            text-align: center;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .org-unit-people {
            display: flex;
            flex-direction: column;
            gap: 9px;
            width: 100%;
            margin-top: 10px;
        }

        .org-unit-people .org-card {
            padding: 12px 7px;
        }

        .org-unit-people .org-position {
            font-size: 11px;
        }

        .org-unit-people .org-name {
            font-size: 12px;
        }

        .org-bureau-title {
            background: #f1f5f9;
            border-color: #cbd5e1;
            border-left-color: #64748b;
            color: #334155;
        }

        .org-note {
            font-size: 12px;
            color: #64748b;
            margin-top: 15px;
        }

        @media (max-width: 768px) {
            .org-banner {
                padding: 20px;
            }
        }
    </style>

    <div class="py-8">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 org-page">

            {{-- HEADER --}}
            <div class="org-banner">
                <h3 class="text-2xl font-bold mb-2">
                    Struktur Organisasi HMTI FT UNAND
                </h3>

                @if ($activePeriod)
                    <p>
                        Periode Kepengurusan:
                        <strong>{{ $activePeriod->name }}</strong>
                    </p>
                @else
                    <p>Belum ada periode kepengurusan yang aktif.</p>
                @endif
            </div>

            {{-- TOMBOL --}}
            <div class="org-actions">
                <a href="{{ route('admin.management-members.index') }}"
                   class="btn-manage">
                    Kelola Data Pengurus
                </a>

                <a href="{{ route('admin.management-members.create') }}"
                   class="btn-add">
                    + Tambah Pengurus
                </a>
            </div>

            @if ($activePeriod)

                @php
                    $chair = $coreMembers->first(
                        fn ($item) => $item->position->name === 'Ketua Himpunan'
                    );

                    $viceChair = $coreMembers->first(
                        fn ($item) => $item->position->name === 'Wakil Ketua Himpunan'
                    );

                    $secretary = $coreMembers->first(
                        fn ($item) => $item->position->name === 'Sekretaris Himpunan'
                    );

                    $treasurer = $coreMembers->first(
                        fn ($item) => $item->position->name === 'Bendahara Himpunan'
                    );

                    $allUnits = $departments->concat(
                        $bureau ? collect([$bureau]) : collect()
                    );

                    $unitOrder = [
                        'Departemen Keanggotaan',
                        'Departemen Akademi dan Keprofesian',
                        'Departemen Hubungan Masyarakat',
                        'Departemen Media dan Komunikasi',
                        'Departemen Penelitian dan Pengembangan',
                        'Biro Rumah Tangga',
                    ];

                    $allUnits = $allUnits->sortBy(
                        fn ($unit) => array_search($unit->name, $unitOrder)
                    )->values();
                @endphp

                <section class="mb-8">

                    <h4 class="org-section-title">
                        BAGAN HIERARKI ORGANISASI
                    </h4>

                    <div class="overflow-x-auto border border-gray-200 rounded-xl bg-gray-50">

                        <div class="org-chart">

                            {{-- KETUA DAN WAKIL --}}
                            <div class="org-leadership">

                                <div class="org-card chair">
                                    <div class="org-position">
                                        KETUA HIMPUNAN
                                    </div>

                                    @if ($chair)
                                        <div class="org-name">
                                            {{ $chair->member->name }}
                                        </div>
                                    @else
                                        <div class="org-empty">
                                            Belum terdaftar
                                        </div>
                                    @endif
                                </div>

                                <div class="org-card vice">
                                    <div class="org-position">
                                        WAKIL KETUA HIMPUNAN
                                    </div>

                                    @if ($viceChair)
                                        <div class="org-name">
                                            {{ $viceChair->member->name }}
                                        </div>
                                    @else
                                        <div class="org-empty">
                                            Belum terdaftar
                                        </div>
                                    @endif
                                </div>

                            </div>

                            {{-- SEKRETARIS DAN BENDAHARA --}}
                            <div class="org-core-structure">

                                <div class="org-core-horizontal"></div>

                                <div class="org-core-cards">

                                    <div class="org-core-column">
                                        <div class="org-card secretary">
                                            <div class="org-position">
                                                SEKRETARIS HIMPUNAN
                                            </div>

                                            @if ($secretary)
                                                <div class="org-name">
                                                    {{ $secretary->member->name }}
                                                </div>
                                            @else
                                                <div class="org-empty">
                                                    Belum terdaftar
                                                </div>
                                            @endif
                                        </div>
                                    </div>

                                    <div class="org-core-column">
                                        <div class="org-card treasurer">
                                            <div class="org-position">
                                                BENDAHARA HIMPUNAN
                                            </div>

                                            @if ($treasurer)
                                                <div class="org-name">
                                                    {{ $treasurer->member->name }}
                                                </div>
                                            @else
                                                <div class="org-empty">
                                                    Belum terdaftar
                                                </div>
                                            @endif
                                        </div>
                                    </div>

                                </div>
                            </div>

                            {{-- GARIS MENUJU ENAM UNIT --}}
                            <div class="org-units-connector"></div>

                            {{-- ENAM UNIT ORGANISASI --}}
                            <div class="org-unit-grid">

                                @foreach ($allUnits as $unit)

                                    @php
                                        $people = $unit->managementMembers
                                            ->filter(function ($person) {
                                                return in_array(
                                                    $person->position->name,
                                                    [
                                                        'Kepala Departemen',
                                                        'Sekretaris Departemen',
                                                        'Kepala Biro',
                                                        'Sekretaris Biro',
                                                    ]
                                                );
                                            })
                                            ->sortBy(function ($person) {
                                                $order = [
                                                    'Kepala Departemen' => 1,
                                                    'Kepala Biro' => 1,
                                                    'Sekretaris Departemen' => 2,
                                                    'Sekretaris Biro' => 2,
                                                ];

                                                return $order[$person->position->name] ?? 3;
                                            });
                                    @endphp

                                    <div class="org-unit-column">

                                        <div class="org-unit-title {{ $unit->name === 'Biro Rumah Tangga' ? 'org-bureau-title' : '' }}">
                                            {{ $unit->name }}
                                        </div>

                                        <div class="org-unit-people">

                                            @forelse ($people as $person)

                                                <div class="org-card {{ str_contains($person->position->name, 'Kepala') ? 'unit-head' : 'unit-secretary' }}">

                                                    <div class="org-position">
                                                        {{ $person->position->name }}
                                                    </div>

                                                    <div class="org-name">
                                                        {{ $person->member->name }}
                                                    </div>

                                                </div>

                                            @empty

                                                <div class="org-empty">
                                                    Belum ada data Kepala atau Sekretaris yang terdaftar.
                                                </div>

                                            @endforelse

                                        </div>
                                    </div>

                                @endforeach

                            </div>

                        </div>
                    </div>

                    <p class="org-note">
                        Bagan menampilkan Kepala dan Sekretaris dari setiap unit
                        yang telah terdaftar pada sistem untuk periode
                        {{ $activePeriod->name }}.
                        Data anggota lainnya tetap tersimpan dalam sistem.
                    </p>

                </section>

            @endif

        </div>
    </div>
</x-app-layout>
