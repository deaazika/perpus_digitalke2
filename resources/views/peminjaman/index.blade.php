<style>
    :root {
        --primary: #4f46e5;
        --bg-body: #f1f5f9;
        --text-dark: #334155;
        --white: #ffffff;
    }

    body {
        font-family: 'Inter', system-ui, sans-serif;
        background-color: var(--bg-body);
        color: var(--text-dark);
        padding: 40px 20px;
        margin: 0;
    }

    .container {
        max-width: 1000px;
        margin: 0 auto;
        background: var(--white);
        padding: 30px;
        border-radius: 16px;
        box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1);
    }

    h2 {
        font-size: 1.5rem;
        margin-bottom: 25px;
        border-left: 5px solid var(--primary);
        padding-left: 15px;
        color: #1e293b;
    }

    /* Table Styling */
    table {
        width: 100%;
        border-collapse: separate;
        border-spacing: 0;
        margin-top: 10px;
    }

    th {
        background-color: #f8fafc;
        color: #64748b;
        text-align: left;
        padding: 15px;
        font-size: 0.8rem;
        text-transform: uppercase;
        letter-spacing: 0.05em;
        border-bottom: 2px solid #e2e8f0;
    }

    td {
        padding: 15px;
        border-bottom: 1px solid #f1f5f9;
        font-size: 0.95rem;
        vertical-align: middle;
    }

    tr:hover td {
        background-color: #f8fafc;
    }

    /* Badge Status */
    .badge {
        padding: 5px 12px;
        border-radius: 50px;
        font-size: 0.75rem;
        font-weight: 700;
        display: inline-block;
    }

    .status-dipinjam {
        background: #fef3c7;
        color: #92400e;
    }

    .status-kembali {
        background: #dcfce7;
        color: #166534;
    }

    .date-text {
        color: #64748b;
        font-size: 0.85rem;
    }

    @media (max-width: 600px) {
        .container { padding: 15px; overflow-x: auto; }
    }
</style>

<div class="container">
    <h2>📊 Log Peminjaman Buku</h2>

    <table>
        <thead>
            <tr>
                <th>Judul Buku</th>
                <th>Peminjam (User)</th>
                <th>TanggalPeminjaman</th>
                <th style="text-align: center;">Status</th>
            </tr>
        </thead>
        <tbody>
            @foreach($data as $d)
            <tr>
                <td style="font-weight: 600; color: var(--primary);">{{ $d->Judul }}</td>
                <td>{{ $d->NamaLengkap ?? 'Anonim' }}</td>
                <td class="date-text">📅 {{ $d->TanggalPinjam }}</td>
                <td style="text-align: center;">
                    <span class="badge {{ strtolower($d->Status) == 'dipinjam' ? 'status-dipinjam' : 'status-kembali' }}">
                        {{ $d->Status }}
                    </span>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>