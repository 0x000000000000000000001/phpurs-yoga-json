<?php
declare(strict_types=1);

namespace Yoga\JSON;

function undefinedSentinel(): \stdClass
{
    if (\function_exists('\\Foreign\\Ffi\\undefinedSentinel')) {
        return \Foreign\Ffi\undefinedSentinel();
    }
    if (\function_exists('\\Foreign\\undefinedSentinel')) {
        return \Foreign\undefinedSentinel();
    }
    static $fallback = null;
    return $fallback ??= new \stdClass();
}

function _parseJSON(string $payload): mixed
{
    return \json_decode($payload, false, 512, \JSON_THROW_ON_ERROR);
}

function _undefined(): \stdClass
{
    return undefinedSentinel();
}

function stripUndefined(mixed $data, \stdClass $undef): mixed
{
    // JSON has no undefined value; array entries become null, object fields
    // are omitted by the property loop below.
    if ($data === $undef) {
        return null;
    }
    if ($data instanceof \GMP) {
        return \gmp_strval($data, 10);
    }
    if (\is_object($data)) {
        $result = new \stdClass();
        foreach ($data as $k => $v) {
            if ($v !== $undef) {
                $prop = (string) $k;
                $result->$prop = stripUndefined($v, $undef);
            }
        }
        return $result;
    }
    if (\is_array($data)) {
        $result = [];
        foreach ($data as $k => $v) {
            $result[$k] = stripUndefined($v, $undef);
        }
        return $result;
    }
    return $data;
}

function _unsafeStringify(mixed $data): string
{
    $encoded = \json_encode(stripUndefined($data, undefinedSentinel()));
    return $encoded === false ? 'null' : $encoded;
}

function _unsafePrettyStringify(int $spaces, mixed $data): string
{
    $encoded = \json_encode(stripUndefined($data, undefinedSentinel()), \JSON_PRETTY_PRINT);
    return $encoded === false ? 'null' : $encoded;
}
