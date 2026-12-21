<?php
// One instance per request. The shared examples stay read-only.
final class JsonStore
{
    private $data = [];
    private $examples = [];
    private $lock;
    private $file = ROOT.'/storage/local/site.json';

    public function __construct(bool $writing)
    {
        $folder = dirname($this->file);
        if ($writing) {
            if (!is_dir($folder) && !@mkdir($folder, 0700, true) && !is_dir($folder)) {
                throw new RuntimeException('Cannot create storage/local');
            }
            // Lock before reading. PHP releases this handle when the request ends.
            $this->lock = @fopen($folder.'/site.lock', 'c');
            if (!$this->lock || !flock($this->lock, LOCK_EX)) {
                throw new RuntimeException('Cannot lock storage/local');
            }
        }
        if (is_file($this->file)) $this->data = $this->read($this->file);
    }

    private function read(string $file): array
    {
        $data = json_decode((string)@file_get_contents($file), true);
        if (!is_array($data)) throw new RuntimeException('Cannot read '.basename($file));
        return $data;
    }

    public function all(string $table): array
    {
        if (isset($this->data[$table])) return $this->data[$table];
        if (!isset($this->examples[$table])) {
            $this->examples[$table] = $this->read(ROOT.'/storage/data/'.$table.'.json');
        }
        return $this->examples[$table];
    }

    public function save(array $changes): void
    {
        if (!$this->lock) throw new RuntimeException('Write requires a lock');
        $data = array_replace($this->data, $changes);
        $json = json_encode($data, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
        if ($json === false) throw new RuntimeException('Cannot encode JSON');

        // Replace the old file only after the entire new one is on disk.
        $temp = $this->file.'.tmp';
        if (@file_put_contents($temp, $json) !== strlen($json) || !@rename($temp, $this->file)) {
            @unlink($temp);
            throw new RuntimeException('Cannot save storage/local/site.json');
        }
        $this->data = $data;
    }
}
