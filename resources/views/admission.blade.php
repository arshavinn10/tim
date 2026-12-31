<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Formulir Pendaftaran PMB - SMK Analis Kimia Nusa Bangsa</title>
    <style>
        :root{--red:#9b1c2d;--dark:#171717;--muted:#667085;--line:#e5e7eb}*{box-sizing:border-box}body{margin:0;font-family:Arial,sans-serif;color:#171717;background:#f7f8fa}a{text-decoration:none;color:inherit}.top{padding:12px 20px;background:var(--dark);color:#fff;text-align:center;font-size:13px}.nav{width:min(1120px,calc(100% - 40px));margin:auto;display:flex;justify-content:space-between;align-items:center;padding:18px 0}.brand{font-weight:800;color:var(--red)}.back{font-size:14px;font-weight:700;color:var(--red)}main{width:min(940px,calc(100% - 40px));margin:35px auto 70px}.hero{text-align:center;margin-bottom:30px}.hero h1{margin:10px 0;color:var(--red)}.hero p{color:var(--muted);line-height:1.6}.card{background:#fff;border:1px solid var(--line);border-radius:10px;padding:30px;box-shadow:0 12px 30px #00000008}.grid{display:grid;grid-template-columns:1fr 1fr;gap:18px}.field.full{grid-column:1/-1}.field label{display:block;margin-bottom:7px;font-size:14px;font-weight:700}.field input,.field select,.field textarea{width:100%;padding:11px 12px;border:1px solid #cfd4dc;border-radius:6px;font:inherit}.field textarea{min-height:100px}.field input:focus,.field select:focus,.field textarea:focus{outline:2px solid #9b1c2d33;border-color:var(--red)}.error{margin-top:5px;color:#b42318;font-size:13px}.success{margin-bottom:18px;padding:13px;border:1px solid #a9d8bd;border-radius:6px;color:#146c43;background:#effaf3}.empty{padding:18px;border:1px solid #f0c36a;border-radius:6px;background:#fff8e6;color:#7a5200}.submit{margin-top:22px;width:100%;padding:14px;border:0;border-radius:6px;background:var(--red);color:#fff;font-weight:700;font-size:15px;cursor:pointer}@media(max-width:650px){.grid{grid-template-columns:1fr}.field.full{grid-column:auto}.card{padding:20px}}
    </style>
</head>
<body>
    <div class="top">Pendaftaran Peserta Didik Baru · SMK Analis Kimia Nusa Bangsa</div>
    <header class="nav">
        <a class="brand" href="{{ route('home') }}">SMK ANK NUSA BANGSA</a>
        <a class="back" href="{{ route('home') }}">← Kembali</a>
    </header>
    <main>
        <section class="hero">
            <h1>Formulir Pendaftaran PMB</h1>
            <p>Isi data calon peserta didik dengan lengkap dan benar.</p>
        </section>
        <section class="card">
            @if(session('status'))
                <div class="success">{{ session('status') }}</div>
            @endif
            @if($admissions->isEmpty())
                <div class="empty">Saat ini belum ada periode penerimaan yang dibuka.</div>
            @elseif($majors->isEmpty())
                <div class="empty">Belum ada program keahlian yang tersedia.</div>
            @else
                <form method="POST" action="{{ route('pmb.store') }}">
                    @csrf
                    <div class="grid">
                        <div class="field full">
                            <label for="admission_id">Periode PMB *</label>
                            <select id="admission_id" name="admission_id" required>
                                <option value="">Pilih periode</option>
                                @foreach($admissions as $admission)
                                    <option value="{{ $admission->id }}" @selected(old('admission_id') == $admission->id)>
                                        {{ $admission->title }}@if($admission->start_date || $admission->end_date) ({{ optional($admission->start_date)->format('d/m/Y') }} - {{ optional($admission->end_date)->format('d/m/Y') }})@endif
                                    </option>
                                @endforeach
                            </select>
                            @error('admission_id')<div class="error">{{ $message }}</div>@enderror
                        </div>
                        <div class="field full">
                            <label for="major_id">Program Keahlian *</label>
                            <select id="major_id" name="major_id" required>
                                <option value="">Pilih program keahlian</option>
                                @foreach($majors as $major)
                                    <option value="{{ $major->id }}" @selected(old('major_id') == $major->id)>{{ $major->name }}</option>
                                @endforeach
                            </select>
                            @error('major_id')<div class="error">{{ $message }}</div>@enderror
                        </div>
                        <div class="field"><label for="applicant_name">Nama Lengkap *</label><input id="applicant_name" name="applicant_name" value="{{ old('applicant_name') }}" maxlength="255" required>@error('applicant_name')<div class="error">{{ $message }}</div>@enderror</div>
                        <div class="field"><label for="nisn">NISN *</label><input id="nisn" name="nisn" value="{{ old('nisn') }}" maxlength="20" required>@error('nisn')<div class="error">{{ $message }}</div>@enderror</div>
                        <div class="field"><label for="birth_place">Tempat Lahir *</label><input id="birth_place" name="birth_place" value="{{ old('birth_place') }}" maxlength="100" required>@error('birth_place')<div class="error">{{ $message }}</div>@enderror</div>
                        <div class="field"><label for="birth_date">Tanggal Lahir *</label><input id="birth_date" name="birth_date" type="date" value="{{ old('birth_date') }}" required>@error('birth_date')<div class="error">{{ $message }}</div>@enderror</div>
                        <div class="field"><label for="gender">Jenis Kelamin *</label><select id="gender" name="gender" required><option value="">Pilih jenis kelamin</option><option @selected(old('gender') === 'Laki-laki')>Laki-laki</option><option @selected(old('gender') === 'Perempuan')>Perempuan</option></select>@error('gender')<div class="error">{{ $message }}</div>@enderror</div>
                        <div class="field"><label for="email">Email *</label><input id="email" name="email" type="email" value="{{ old('email') }}" maxlength="255" required>@error('email')<div class="error">{{ $message }}</div>@enderror</div>
                        <div class="field"><label for="phone">Nomor Telepon *</label><input id="phone" name="phone" value="{{ old('phone') }}" maxlength="20" required>@error('phone')<div class="error">{{ $message }}</div>@enderror</div>
                        <div class="field"><label for="origin_school">Sekolah Asal *</label><input id="origin_school" name="origin_school" value="{{ old('origin_school') }}" maxlength="255" required>@error('origin_school')<div class="error">{{ $message }}</div>@enderror</div>
                        <div class="field full"><label for="address">Alamat Lengkap *</label><textarea id="address" name="address" required>{{ old('address') }}</textarea>@error('address')<div class="error">{{ $message }}</div>@enderror</div>
                    </div>
                    <button class="submit" type="submit">Kirim Pendaftaran</button>
                </form>
            @endif
        </section>
    </main>
</body>
</html>
