@include ('templates.header')

<body>
    <div class="h-100 flex-grow-1 p-4 main-content">
        <h1>Update Jadwal</h1>
        @if ($errors->any())
            <div class="alert alert-danger">
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif
        <div class="card">
            <div class="card-body">
                <form action="{{ route('jadwal.update', $jadwal->id) }}" method="POST">
                    @csrf
                    @method('PUT')
                    <div class="mb-3">
                        <label for="hari" class="form-label">Hari</label>
                        <input type="date" class="form-control" name="hari" id="hari"
                            value="{{ $jadwal->hari }}" required>
                    </div>
                    <div class="mb-3">
                        <label for="mulai" class="form-label">Jam Selesai</label>
                        <input type="time" class="form-control" name="jam_mulai" id="jam_mulai"
                            value="{{ $jadwal->jam_mulai }}"required>
                    </div>
                    <div class="mb-3">
                        <label for="selesai" class="form-label">Jam Selesai</label>
                        <input type="time" class="form-control" name="jam_selesai" id="jam_selesai"
                            value="{{ $jadwal->jam_selesai }}"required>
                    </div>
                    <div class="mb-3">
                        <label for="mapel" class="form-label">Mata Pelajaran</label>
                        <input type="text" class="form-control" name="mata_pelajaran" id="mata_pelajaran"
                            value="{{ $jadwal->mata_pelajaran }}" required>
                    </div>
                    <div class="mb-3">
                        <label for="guru" class="form-label">Guru Pengampu</label>
                        <input type="text" class="form-control" name="guru_pengampu" id="guru_pengampu"
                            value="{{ $jadwal->guru_pengampu }}" required>
                    </div>
                    <div class="mb-3">
                        <label for="kelas" class="form-label">Kelas</label>
                        <input type="text" class="form-control" name="kelas" id="kelas"
                            value="{{ $jadwal->kelas }}" required>
                    </div>
                    <button type="submit" class="btn btn-primary">Update</button>
                    <a href="{{ route('jadwal.index') }}" class="btn btn-danger">Cancel</a>
                </form>
            </div>
        </div>
    </div>
</body>
