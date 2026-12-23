<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class StatistikController extends Controller
{
    public function index(Request $request)
    {
        $driver = DB::connection()->getDriverName();
        $prefix = $driver === 'pgsql' ? 'statistik.' : '';

        $q = trim((string) $request->query('q', ''));
        $kecamatan = trim((string) $request->query('kecamatan', ''));
        $desa = trim((string) $request->query('desa', ''));
        $kategori = trim((string) $request->query('kategori', ''));
        $sort = trim((string) $request->query('sort', 'nib_asc'));
        if (!in_array($sort, ['nib_asc', 'nama_asc', 'investasi_desc', 'tk_desc'], true)) {
            $sort = 'nib_asc';
        }

        $perPage = 20;
        $page = max(1, (int) $request->query('page', 1));

        if (!$this->hasStatistikTables($driver)) {
            $emptyPaginator = new LengthAwarePaginator([], 0, $perPage, $page, [
                'path' => $request->url(),
                'query' => $request->query(),
            ]);

            return view('user.statistik', [
                'schemaReady' => false,
                'summary' => [
                    'total_pelaku' => 0,
                    'total_investasi' => 0,
                    'total_tenaga_kerja' => 0,
                    'latest_year' => (int) date('Y'),
                    'total_kecamatan' => 0,
                    'total_desa' => 0,
                ],
                'kategoriBreakdown' => [],
                'kecamatanBreakdown' => [],
                'kecamatanOptions' => [],
                'desaByKecamatan' => [],
                'pelakuUsaha' => $emptyPaginator,
                'filters' => [
                    'q' => $q,
                    'kecamatan' => $kecamatan,
                    'desa' => $desa,
                    'kategori' => $kategori,
                    'sort' => $sort,
                ],
                'hasFilter' => false,
            ]);
        }

        $overview = Cache::remember('statistik_pelaku_usaha_overview_v1_' . $driver, 1800, function () use ($prefix) {
            $summaryRow = DB::selectOne("
                SELECT
                    (SELECT COUNT(*) FROM {$prefix}pelaku_usaha) AS total_pelaku,
                    (SELECT COALESCE(SUM(nilai_investasi), 0) FROM {$prefix}jumlah_investasi) AS total_investasi,
                    (SELECT COALESCE(SUM(jumlah_tenaga_kerja), 0) FROM {$prefix}tenaga_kerja) AS total_tenaga_kerja,
                    (SELECT COALESCE(MAX(tahun_pencatatan), 2026) FROM {$prefix}jumlah_investasi) AS latest_year,
                    (SELECT COUNT(*) FROM {$prefix}master_kecamatan) AS total_kecamatan,
                    (SELECT COUNT(*) FROM {$prefix}master_desa) AS total_desa
            ");

            $kategoriRows = DB::select("
                SELECT
                    k.kode_kategori,
                    k.nama_kategori,
                    k.keterangan,
                    COUNT(p.nib) AS total
                FROM {$prefix}kategori_usaha k
                LEFT JOIN {$prefix}pelaku_usaha p ON p.kode_kategori = k.kode_kategori
                GROUP BY k.kode_kategori, k.nama_kategori, k.keterangan
                ORDER BY total DESC, k.nama_kategori ASC
            ");

            $kecamatanRows = DB::select("
                SELECT
                    mk.kode,
                    mk.nama,
                    COUNT(p.nib) AS total
                FROM {$prefix}master_kecamatan mk
                LEFT JOIN {$prefix}pelaku_usaha p ON p.kode_kecamatan = mk.kode
                GROUP BY mk.kode, mk.nama
                ORDER BY total DESC, mk.nama ASC
            ");

            $desaRows = DB::select("
                SELECT kode, nama, kode_kecamatan
                FROM {$prefix}master_desa
                ORDER BY nama ASC
            ");

            $desaByKec = [];
            foreach ($desaRows as $d) {
                $kKode = (string) $d->kode_kecamatan;
                if (!isset($desaByKec[$kKode])) {
                    $desaByKec[$kKode] = [];
                }
                $desaByKec[$kKode][] = [
                    'kode' => (string) $d->kode,
                    'nama' => (string) $d->nama,
                ];
            }

            $kecOptions = $kecamatanRows;
            usort($kecOptions, static fn($a, $b) => strcasecmp((string) $a->nama, (string) $b->nama));

            return [
                'summary' => [
                    'total_pelaku' => (int) ($summaryRow->total_pelaku ?? 0),
                    'total_investasi' => (int) ($summaryRow->total_investasi ?? 0),
                    'total_tenaga_kerja' => (int) ($summaryRow->total_tenaga_kerja ?? 0),
                    'latest_year' => (int) ($summaryRow->latest_year ?? date('Y')),
                    'total_kecamatan' => (int) ($summaryRow->total_kecamatan ?? 0),
                    'total_desa' => (int) ($summaryRow->total_desa ?? 0),
                ],
                'kategori_breakdown' => array_map(static fn($r) => [
                    'kode_kategori' => (string) $r->kode_kategori,
                    'nama_kategori' => (string) $r->nama_kategori,
                    'keterangan' => (string) ($r->keterangan ?? ''),
                    'total' => (int) $r->total,
                ], $kategoriRows),
                'kecamatan_breakdown' => array_map(static fn($r) => [
                    'kode' => (string) $r->kode,
                    'nama' => (string) $r->nama,
                    'total' => (int) $r->total,
                ], $kecamatanRows),
                'kecamatan_options' => array_map(static fn($r) => [
                    'kode' => (string) $r->kode,
                    'nama' => (string) $r->nama,
                    'total' => (int) $r->total,
                ], $kecOptions),
                'desa_by_kecamatan' => $desaByKec,
            ];
        });

        // Pastikan desa yang dipilih memang milik kecamatan aktif (jika kecamatan dipilih)
        if ($kecamatan !== '' && $desa !== '') {
            $validDesas = $overview['desa_by_kecamatan'][$kecamatan] ?? [];
            $isDesaInKec = false;
            foreach ($validDesas as $vd) {
                if ($vd['kode'] === $desa) {
                    $isDesaInKec = true;
                    break;
                }
            }
            if (!$isDesaInKec) {
                $desa = '';
            }
        }

        $hasFilter = ($q !== '' || $kecamatan !== '' || $desa !== '' || $kategori !== '');

        $applyFilters = static function ($query) use ($q, $kecamatan, $desa, $kategori, $driver) {
            if ($kecamatan !== '') {
                $query->where('p.kode_kecamatan', $kecamatan);
            }
            if ($desa !== '') {
                $query->where('p.kode_desa', $desa);
            }
            if ($kategori !== '') {
                $query->where('p.kode_kategori', $kategori);
            }
            if ($q !== '') {
                $escaped = str_replace(['\\', '%', '_'], ['\\\\', '\\%', '\\_'], $q);
                $needle = '%' . mb_strtolower($escaped, 'UTF-8') . '%';

                $query->where(static function ($sub) use ($needle, $q, $driver) {
                    if ($driver === 'pgsql') {
                        $ilike = '%' . str_replace(['\\', '%', '_'], ['\\\\', '\\%', '\\_'], $q) . '%';
                        $sub->where('p.nib', 'ILIKE', $ilike)
                            ->orWhere('p.nama_perusahaan', 'ILIKE', $ilike)
                            ->orWhere('p.nama_pemilik', 'ILIKE', $ilike)
                            ->orWhere('p.jenis_usaha', 'ILIKE', $ilike)
                            ->orWhere('p.kbli', 'ILIKE', $ilike)
                            ->orWhere('p.alamat', 'ILIKE', $ilike);
                    } else {
                        $sub->whereRaw('LOWER(p.nib) LIKE ?', [$needle])
                            ->orWhereRaw('LOWER(p.nama_perusahaan) LIKE ?', [$needle])
                            ->orWhereRaw("LOWER(COALESCE(p.nama_pemilik, '')) LIKE ?", [$needle])
                            ->orWhereRaw('LOWER(p.jenis_usaha) LIKE ?', [$needle])
                            ->orWhereRaw('LOWER(p.kbli) LIKE ?', [$needle])
                            ->orWhereRaw('LOWER(p.alamat) LIKE ?', [$needle]);
                    }
                });
            }
        };

        if (!$hasFilter) {
            $totalFiltered = (int) $overview['summary']['total_pelaku'];
        } else {
            $countQuery = DB::table("{$prefix}pelaku_usaha as p");
            $applyFilters($countQuery);
            $totalFiltered = (int) $countQuery->count();
        }

        $offset = ($page - 1) * $perPage;
        $items = [];

        if ($totalFiltered > 0 && $offset < $totalFiltered) {
            $dataQuery = DB::table("{$prefix}pelaku_usaha as p")
                ->leftJoin("{$prefix}master_kecamatan as mk", 'mk.kode', '=', 'p.kode_kecamatan')
                ->leftJoin("{$prefix}master_desa as md", 'md.kode', '=', 'p.kode_desa')
                ->leftJoin("{$prefix}kategori_usaha as ku", 'ku.kode_kategori', '=', 'p.kode_kategori')
                ->select([
                    'p.nib',
                    'p.nama_pemilik',
                    'p.nama_perusahaan',
                    'p.alamat',
                    'p.kode_desa',
                    'p.kode_kecamatan',
                    'p.kbli',
                    'p.jenis_usaha',
                    'p.kode_kategori',
                    'mk.nama as nama_kecamatan',
                    'md.nama as nama_desa',
                    'ku.nama_kategori',
                    'ku.keterangan as keterangan_kategori',
                    DB::raw("COALESCE((SELECT SUM(ji.nilai_investasi) FROM {$prefix}jumlah_investasi ji WHERE ji.nib = p.nib), 0) as nilai_investasi"),
                    DB::raw("(SELECT MAX(ji.tahun_pencatatan) FROM {$prefix}jumlah_investasi ji WHERE ji.nib = p.nib) as tahun_investasi"),
                    DB::raw("COALESCE((SELECT SUM(tk.jumlah_tenaga_kerja) FROM {$prefix}tenaga_kerja tk WHERE tk.nib = p.nib), 0) as jumlah_tenaga_kerja"),
                    DB::raw("(SELECT MAX(tk.tahun_pencatatan) FROM {$prefix}tenaga_kerja tk WHERE tk.nib = p.nib) as tahun_tk"),
                ]);

            $applyFilters($dataQuery);

            if ($sort === 'nama_asc') {
                $dataQuery->orderBy('p.nama_perusahaan', 'asc')->orderBy('p.nib', 'asc');
            } elseif ($sort === 'investasi_desc') {
                $dataQuery->leftJoin(
                    DB::raw("(SELECT nib, SUM(nilai_investasi) AS total_inv FROM {$prefix}jumlah_investasi GROUP BY nib) ji_ord"),
                    'ji_ord.nib',
                    '=',
                    'p.nib'
                )->orderByRaw('COALESCE(ji_ord.total_inv, 0) DESC')->orderBy('p.nib', 'asc');
            } elseif ($sort === 'tk_desc') {
                $dataQuery->leftJoin(
                    DB::raw("(SELECT nib, SUM(jumlah_tenaga_kerja) AS total_tk FROM {$prefix}tenaga_kerja GROUP BY nib) tk_ord"),
                    'tk_ord.nib',
                    '=',
                    'p.nib'
                )->orderByRaw('COALESCE(tk_ord.total_tk, 0) DESC')->orderBy('p.nib', 'asc');
            } else {
                $dataQuery->orderBy('p.nib', 'asc');
            }

            $items = $dataQuery->offset($offset)->limit($perPage)->get();
        }

        $paginator = new LengthAwarePaginator($items, $totalFiltered, $perPage, $page, [
            'path' => $request->url(),
            'query' => $request->query(),
        ]);

        return view('user.statistik', [
            'schemaReady' => true,
            'summary' => $overview['summary'],
            'kategoriBreakdown' => $overview['kategori_breakdown'],
            'kecamatanBreakdown' => $overview['kecamatan_breakdown'],
            'kecamatanOptions' => $overview['kecamatan_options'],
            'desaByKecamatan' => $overview['desa_by_kecamatan'],
            'pelakuUsaha' => $paginator,
            'filters' => [
                'q' => $q,
                'kecamatan' => $kecamatan,
                'desa' => $desa,
                'kategori' => $kategori,
                'sort' => $sort,
            ],
            'hasFilter' => $hasFilter,
        ]);
    }

    private function hasStatistikTables(string $driver): bool
    {
        try {
            if ($driver === 'pgsql') {
                $row = DB::selectOne("SELECT to_regclass('statistik.pelaku_usaha') AS reg");
                return !empty($row?->reg);
            }

            return Schema::hasTable('pelaku_usaha');
        } catch (\Throwable $e) {
            return false;
        }
    }
}
