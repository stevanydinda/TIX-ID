@extends('template.app')

@section('content')
    <div class="container pt-5">
        <div class="card-body">
            <i class="fa-solid fa-location-dot me-3"></i><b>{{ $schedules[0]['cinema']['location'] }}
                <hr>
                @foreach ($schedules as $schedule)
                    <div class ="my-2">
                        <div class="d-flex">
                            <div style="width: 150px; height: 200px;">
                                <img src="{{ asset('storage/' . $schedule['movie']['poster']) }}" alt=""
                                    class="w-100">
                            </div>
                            <div class="ms-5 mt-4">
                                <h5>{{ $schedule['movie']['title'] }}</h5>
                                <table>
                                    <tr>
                                        <td><b class="text-secodary">Genre</b></td>
                                        <td class="px-3">:</td>
                                        <td>{{ $schedule['movie']['genre'] }}</td>
                                    </tr>
                                    <tr>
                                        <td><b class="text-secodary">Durasi</b></td>
                                        <td class="px-3">:</td>
                                        <td>{{ $schedule['movie']['duration'] }}</td>
                                    </tr>
                                    <tr>
                                        <td><b class="text-secodary">Sutradara</b></td>
                                        <td class="px-3">:</td>
                                        <td>{{ $schedule['movie']['director'] }}</td>
                                    </tr>
                                    <tr>
                                        <td><b class="text-secodary">Rating Usia</b></td>
                                        <td class="px-3">:</td>
                                        <td>{{ $schedule['movie']['age_rating'] }}+</td>
                                    </tr>
                                </table>
                            </div>
                        </div>
                        <div class = "w-100 my-3">
                            <div class ="d-flex justify-content-end">
                                <div>
                                    <b>Rp. {{ number_format($schedule['price'], 0, ',', '.') }}</b>
                                </div>
                            </div>
                            <div class ="d-flex gap-3 ps-3 my-2">
                                @foreach ($schedule['hours'] as $index => $hours)
                                    {{-- this: ngirim element html yang di klik ke jsnya --}}
                                    <div class="btn btn-outline-secondary"
                                        onclick="selectedHour('{{ $schedule->id }}', '{{ $index }}', this)">
                                        {{ $hours }}</div>
                                @endforeach
                            </div>
                        </div>
                    </div>
                    <hr>
                @endforeach
        </div>
    </div>
    <div class="w-100 p-2 text-center fixed-bottom" id="wrapper-btn">
        <a href="" id="btn-ticket" class="fa-solid fa-ticket"> Beli Tiket</a>
    </div>
@endsection

@push('script')
    <script>
        let selectedHours = null;
        let scheduleId = null;
        let lastClickedElement = null;

        function selectedHour(scheduleId, hourId, el) {
            //memindahkan data dari parameter ke vars luar
            selectedHours = hourId;
            selectedSchedule = scheduleId;
            //nmenerima styling warna ke kotak jam element yang du click
            if (lastClickedElement) {
                lastClickedElement.style.background = "";
                lastClickedElement.style.color = "";
                lastClickedElement.style.borderColor = "";
            }
            //beru warna ke element yang baru di klik
            el.style.background = '#112646'; // warna biru
            el.style.color = 'white'; // warna putih
            el.style.borderColor = '#112646'; // warna biru

            //update last clicked element yang baru di click
            lastClickedElement = el;

            let btnWrapper = document.querySelector('#wrapper-btn');
            let btnTicket = document.querySelector('#btn-ticket');
            1
            btnWrapper.style.background = "#112646";
            btnTicket.style.color = "white";
            btnWrapper.style.borderColor = "#112646";

            // set route
            let url = "{{ route('schedules.show_seats', ['scheduleId' => ':scheduleId', 'hourId' => ':hourId']) }}"
                .replace(':scheduleId', scheduleId) // mengganti schedule e=menjadi id schedule yang didapat sebelumnya
                .replace(':hourId', hourId);
            // isi href pada beli tiket
            btnTicket.href = url;
        }
    </script>
@endpush
