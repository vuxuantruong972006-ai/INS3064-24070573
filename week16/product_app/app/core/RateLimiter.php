<?php
namespace App\Core;

final class RateLimiter {
    private const MAX_FAILURES = 5;
    private const WINDOW = 900;
    // Lock per IP across checking credentials and recording the result.
    // Only REMOTE_ADDR is trusted, not client-supplied forwarding headers.
    public static function attempt(string $ip, callable $authenticate): array {
        $dir = dirname(__DIR__,2).'/storage/ratelimit';
        if (!is_dir($dir) && !@mkdir($dir,0700,true) && !is_dir($dir)) {
            throw new \RuntimeException('Rate limiter storage unavailable.');
        }
        $path = $dir.'/'.hash('sha256',$ip).'.json';
        $file = @fopen($path,'c+');
        if (!$file) throw new \RuntimeException('Rate limiter storage unavailable.');
        try {
            if (!flock($file,LOCK_EX)) throw new \RuntimeException('Rate limiter lock unavailable.');
            $raw = stream_get_contents($file);
            $history = $raw === '' ? [] : json_decode($raw,true);
            if (!is_array($history)) throw new \RuntimeException('Rate limiter data unavailable.');
            $now = time();
            $history = array_values(array_filter($history,static fn($t)=>is_int($t) && $t > $now-self::WINDOW));
            if (count($history)>=self::MAX_FAILURES) {
                return ['user'=>null,'wait'=>max(1,min($history)+self::WINDOW-$now)];
            }
            $user = $authenticate();
            if ($user) $history=[];
            else $history[]=time();
            $encoded=json_encode($history,JSON_THROW_ON_ERROR);
            rewind($file);
            if (!ftruncate($file,0) || fwrite($file,$encoded)!==strlen($encoded) || !fflush($file)) {
                throw new \RuntimeException('Rate limiter storage unavailable.');
            }
            return ['user'=>$user,'wait'=>count($history)>=self::MAX_FAILURES ? max(1,min($history)+self::WINDOW-time()) : 0];
        } finally {
            flock($file,LOCK_UN);
            fclose($file);
        }
    }
}
