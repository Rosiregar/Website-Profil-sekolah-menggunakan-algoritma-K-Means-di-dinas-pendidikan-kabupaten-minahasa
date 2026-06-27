<?php
declare(strict_types=1);

namespace AppModels;

use AppCore\Database;
use PDO;

class School
{
    private PDO $db;

    public function __construct()
    {
        $this->db = Database::getConnection();
    }

    public function search(string $q, string $kecamatan): array
    {
        $sql = 'SELECT * FROM schools WHERE 1=1';
        $params = [];
        if ($q !== '') {
            $sql .= ' AND nama_sekolah LIKE ?';
            $params[] = '%' . $q . '%';
        }
        if ($kecamatan !== '') {
            $sql .= ' AND kecamatan = ?';
            $params[] = $kecamatan;
        }
        $sql .= ' ORDER BY kecamatan, nama_sekolah';
        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }

    public function filter(string $q = '', string $kecamatan = '', string $jenjang = '', string $status = ''): array
    {
        $sql = 'SELECT id_sekolah, kecamatan, nama_sekolah, jenjang, status, siswa, guru_l, guru_p FROM schools WHERE 1=1';
        $params = [];
        if ($q !== '') { $sql .= ' AND nama_sekolah LIKE ?'; $params[] = '%' . $q . '%'; }
        if ($kecamatan !== '') { $sql .= ' AND kecamatan = ?'; $params[] = $kecamatan; }
        if ($jenjang !== '') { $sql .= ' AND jenjang = ?'; $params[] = $jenjang; }
        if ($status !== '') { $sql .= ' AND status = ?'; $params[] = $status; }
        $sql .= ' ORDER BY kecamatan, nama_sekolah';
        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }

    public function getDistinctKecamatan(): array
    {
        $rows = $this->db->query('SELECT DISTINCT kecamatan FROM schools ORDER BY kecamatan')->fetchAll();
        return array_map(fn($r) => $r['kecamatan'], $rows);
    }

    public function importCsv(string $filePath): array
    {
        $delimiter = $this->detectDelimiter($filePath);
        $handle = fopen($filePath, 'r');
        if ($handle === false) {
            return [0, 0, ['Tidak bisa membaca file']];
        }

        $inserted = 0; $skipped = 0; $errors = [];
        $headerMap = [];
        $line = 0;

        while (($row = fgetcsv($handle, 0, $delimiter)) !== false) {
            $line++;
            if ($line === 1) {
                $headerMap = $this->normalizeHeader($row);
                continue;
            }
            if (count($row) === 0) { $skipped++; continue; }
            try {
                $data = $this->mapRow($row, $headerMap);
                if (!$this->isValid($data)) { $skipped++; continue; }
                $this->upsertSchool($data);
                $inserted++;
            } catch (\Throwable $e) {
                $errors[] = 'Baris ' . $line . ': ' . $e->getMessage();
            }
        }
        fclose($handle);
        return [$inserted, $skipped, $errors];
    }

	public function previewCsv(string $filePath, int $limit = 10): array
	{
        $delimiter = $this->detectDelimiter($filePath);
        $handle = fopen($filePath, 'r');
		if ($handle === false) {
			return [];
		}
		$rows = [];
		$line = 0; $map = [];
        while (($row = fgetcsv($handle, 0, $delimiter)) !== false) {
			$line++;
			if ($line === 1) { $map = $this->normalizeHeader($row); continue; }
			try {
				$rows[] = $this->mapRow($row, $map);
				if (count($rows) >= $limit) break;
			} catch (\Throwable $e) { /* skip */ }
		}
		fclose($handle);
		return $rows;
	}

    private function detectDelimiter(string $filePath): string
    {
        $firstLine = '';
        $h = fopen($filePath, 'r');
        if ($h !== false) {
            $firstLine = (string)fgets($h, 4096);
            fclose($h);
        }
        $candidates = ["\t", ';', ','];
        $best = ';'; $bestCount = -1; // default to semicolon when unclear
        foreach ($candidates as $d) {
            $count = substr_count($firstLine, (string)$d);
            if ($count > $bestCount) { $bestCount = $count; $best = (string)$d; }
        }
        return $best;
    }

    private function normalizeHeader(array $header): array
    {
        $map = [];
        foreach ($header as $i => $name) {
            $k = strtolower(trim((string)$name));
            $k = str_replace([' ', '-'], '_', $k);
            if ($k === 'id' || $k === 'id_sekolah' || $k === 'kode_sekolah') {
                $map['id_sekolah'] = $i;
            } elseif ($k === 'kecamatan' || $k === 'kec') {
                $map['kecamatan'] = $i;
            } elseif ($k === 'nama_sekolah' || $k === 'nama' || $k === 'sekolah' || $k === 'nama__sekolah') {
                $map['nama_sekolah'] = $i;
            } elseif ($k === 'jenjang' || $k === 'level' || $k === 'tingkat') {
                $map['jenjang'] = $i;
            } elseif ($k === 'status' || $k === 'negeri_swasta' || $k === 'kategori') {
                $map['status'] = $i;
            } elseif ($k === 'siswa' || $k === 'jumlah_siswa') {
                $map['siswa'] = $i;
            } elseif ($k === 'guru_l' || $k === 'guru_laki' || $k === 'guru_lk' || $k === 'guru_laki_laki') {
                $map['guru_l'] = $i;
            } elseif ($k === 'guru_p' || $k === 'guru_perempuan' || $k === 'guru_pr') {
                $map['guru_p'] = $i;
            } else {
                $map[$k] = $i;
            }
        }
        return $map;
    }

    private function mapRow(array $row, array $map): array
    {
        $get = function(string $key, $default = null) use ($row, $map) {
            if (isset($map[$key])) return $row[$map[$key]];
            return $default;
        };
        return [
            'id_sekolah' => trim((string)$get('id_sekolah', '')),
            'kecamatan' => trim((string)$get('kecamatan', '')),
            'nama_sekolah' => trim((string)$get('nama_sekolah', '')),
            'jenjang' => trim((string)$get('jenjang', '')),
            'status' => trim((string)$get('status', '')),
            'siswa' => (int)($get('siswa', 0)),
            'guru_l' => (int)($get('guru_l', 0)),
            'guru_p' => (int)($get('guru_p', 0)),
        ];
    }

    private function isValid(array $data): bool
    {
        return $data['kecamatan'] !== '' && $data['nama_sekolah'] !== '';
    }

    private function upsertSchool(array $d): void
    {
        if (!empty($d['id_sekolah'])) {
            $stmt = $this->db->prepare('SELECT id FROM schools WHERE id_sekolah = ? LIMIT 1');
            $stmt->execute([$d['id_sekolah']]);
        } else {
            $stmt = $this->db->prepare('SELECT id FROM schools WHERE nama_sekolah = ? AND kecamatan = ? LIMIT 1');
            $stmt->execute([$d['nama_sekolah'], $d['kecamatan']]);
        }
        $exists = $stmt->fetch();
        if ($exists) {
            $upd = $this->db->prepare('UPDATE schools SET id_sekolah=?, kecamatan=?, nama_sekolah=?, jenjang=?, status=?, siswa=?, guru_l=?, guru_p=? WHERE id=?');
            $upd->execute([
                $d['id_sekolah'] ?? null,
                $d['kecamatan'],
                $d['nama_sekolah'],
                $d['jenjang'] ?? '',
                $d['status'] ?? '',
                $d['siswa'] ?? 0,
                $d['guru_l'] ?? 0,
                $d['guru_p'] ?? 0,
                $exists['id']
            ]);
        } else {
            $ins = $this->db->prepare('INSERT INTO schools (id_sekolah, kecamatan, nama_sekolah, jenjang, status, siswa, guru_l, guru_p) VALUES (?,?,?,?,?,?,?,?)');
            $ins->execute([
                $d['id_sekolah'] ?? null,
                $d['kecamatan'],
                $d['nama_sekolah'],
                $d['jenjang'] ?? '',
                $d['status'] ?? '',
                $d['siswa'] ?? 0,
                $d['guru_l'] ?? 0,
                $d['guru_p'] ?? 0
            ]);
        }
    }

    public function getSummaryStats(): array
    {
        $row = $this->db->query('SELECT COUNT(*) as total_sekolah, SUM(siswa) as total_siswa, SUM(guru_l + guru_p) as total_guru FROM schools')->fetch();
        $byJenjang = $this->getCountsByJenjang();
        $map = ['SD'=>0,'SMP'=>0,'SMA'=>0];
        foreach ($byJenjang as $r) {
            $j = strtoupper(trim((string)$r['jenjang']));
            if (isset($map[$j])) { $map[$j] = (int)$r['jumlah']; }
        }
        return [
            'total_sekolah' => (int)($row['total_sekolah'] ?? 0),
            'total_sd' => $map['SD'],
            'total_smp' => $map['SMP'],
            'total_sma' => $map['SMA'],
            'total_guru' => (int)($row['total_guru'] ?? 0),
            'total_siswa' => (int)($row['total_siswa'] ?? 0),
            'total_rombel' => null,
        ];
    }

    public function getFeatureMatrix(array $features): array
    {
        $cols = array_map(fn($f) => preg_replace('/[^a-z0-9_]/', '', strtolower($f)), $features);
        $select = implode(',', array_map(fn($c) => $c, $cols));
        $rows = $this->db->query('SELECT nama_sekolah, ' . $select . ' FROM schools ORDER BY kecamatan, nama_sekolah')->fetchAll();
        $matrix = [];
        $names = [];
        foreach ($rows as $r) {
            $names[] = $r['nama_sekolah'];
            $vec = [];
            foreach ($cols as $c) { $vec[] = (float)$r[$c]; }
            $matrix[] = $vec;
        }
        return ['matrix' => $matrix, 'names' => $names];
    }

    public function getOrderedRows(): array
    {
        $sql = 'SELECT id_sekolah, kecamatan, nama_sekolah, jenjang, status, siswa, guru_l, guru_p FROM schools ORDER BY kecamatan, nama_sekolah';
        return $this->db->query($sql)->fetchAll();
    }

	public function getCountsByKecamatan(): array
	{
		$sql = 'SELECT kecamatan, COUNT(*) as jumlah FROM schools GROUP BY kecamatan ORDER BY jumlah DESC, kecamatan ASC';
		return $this->db->query($sql)->fetchAll();
	}

	public function getCountsByJenjang(): array
	{
		$sql = 'SELECT jenjang, COUNT(*) as jumlah FROM schools GROUP BY jenjang ORDER BY jumlah DESC, jenjang ASC';
		return $this->db->query($sql)->fetchAll();
	}
}


