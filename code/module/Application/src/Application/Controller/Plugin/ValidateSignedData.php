<?php

namespace Application\Controller\Plugin;

use OpenSSLAsymmetricKey;
use OpenSSLCertificate;
use Laminas\Mvc\Controller\Plugin\AbstractPlugin;
use Application\Exception\InvalidSignatureException;
use Application\Exception\InvalidPublicKeyException;

class ValidateSignedData extends AbstractPlugin
{
    public function __invoke(string $data, string $encoded_signature, OpenSSLAsymmetricKey|OpenSSLCertificate|array|string $publicKey, int $algo = OPENSSL_ALGO_SHA1): bool
    {
        $publicKey = openssl_get_publickey($publicKey);
        if(!$publicKey) {
            throw new InvalidPublicKeyException();
        }
        $signature = base64_decode($encoded_signature);
        // state whether signature is okay or not
        if(openssl_verify($data, $signature, $publicKey, $algo) !== 1) {
            throw new InvalidSignatureException();
        }
        return true;
    }
}
