<?php

namespace App\Services;

use InvalidArgumentException;

class QrisDynamicService
{
    /**
     * Static GoPay Merchant QRIS payload (Kampus MATLA, NMID ID1026657571802)
     * used for the isolated /test-qris sandbox.
     */
    public const DEFAULT_STATIC_QRIS = '00020101021126610014COM.GO-JEK.WWW01189360091433784691620210G3784691620303UMI51440014ID.CO.QRIS.WWW0215ID10266575718020303UMI5204829953033605802ID5912Kampus MATLA6011BATANG HARI61053661362070703A0163046FF7';

    /**
     * Compute standard EMVCo CRC-16/CCITT-FALSE checksum (poly 0x1021, init 0xFFFF).
     */
    public function crc16Ccitt(string $data): string
    {
        $crc = 0xFFFF;
        $length = strlen($data);

        for ($i = 0; $i < $length; $i++) {
            $crc ^= (ord($data[$i]) << 8);
            for ($bit = 0; $bit < 8; $bit++) {
                if (($crc & 0x8000) !== 0) {
                    $crc = (($crc << 1) ^ 0x1021) & 0xFFFF;
                } else {
                    $crc = ($crc << 1) & 0xFFFF;
                }
            }
        }

        return strtoupper(str_pad(dechex($crc), 4, '0', STR_PAD_LEFT));
    }

    /**
     * Parse top-level EMVCo TLV tags in order.
     *
     * @return array<int, array{tag: string, value: string}>
     */
    public function parseTlv(string $payload): array
    {
        $payload = trim($payload);
        $len = strlen($payload);
        $pos = 0;
        $tags = [];

        while ($pos + 4 <= $len) {
            $tag = substr($payload, $pos, 2);
            $lenStr = substr($payload, $pos + 2, 2);

            if (!ctype_digit($lenStr)) {
                throw new InvalidArgumentException("Invalid TLV length at offset {$pos}");
            }

            $valueLen = (int) $lenStr;
            if ($pos + 4 + $valueLen > $len) {
                throw new InvalidArgumentException("Truncated TLV value for tag {$tag}");
            }

            $value = substr($payload, $pos + 4, $valueLen);
            $tags[] = ['tag' => $tag, 'value' => $value];
            $pos += 4 + $valueLen;
        }

        return $tags;
    }

    /**
     * Convert a static QRIS EMVCo payload into a Dynamic QRIS with a locked IDR amount.
     */
    public function generateDynamic(string $staticPayload, int $amount): string
    {
        if ($amount <= 0) {
            throw new InvalidArgumentException('Nominal QRIS harus lebih dari 0.');
        }

        $tags = $this->parseTlv($staticPayload);
        $amountStr = (string) $amount;
        $amountInserted = false;
        $built = '';

        foreach ($tags as $entry) {
            $tag = $entry['tag'];
            $value = $entry['value'];

            // Skip existing amount (54) and old CRC (63)
            if ($tag === '54' || $tag === '63') {
                continue;
            }

            // Switch Point of Initiation Method from 11 (Static) to 12 (Dynamic)
            if ($tag === '01') {
                $value = '12';
            }

            $built .= $this->encodeTlv($tag, $value);

            // Insert Tag 54 (Transaction Amount) immediately after Tag 53 (Currency)
            if ($tag === '53' && !$amountInserted) {
                $built .= $this->encodeTlv('54', $amountStr);
                $amountInserted = true;
            }
        }

        if (!$amountInserted) {
            $built .= $this->encodeTlv('54', $amountStr);
        }

        // Append Tag 63 header + freshly calculated CRC-16/CCITT-FALSE
        $withoutCrc = $built . '6304';
        $crc = $this->crc16Ccitt($withoutCrc);

        return $withoutCrc . $crc;
    }

    /**
     * Extract displayable merchant details from a QRIS string.
     *
     * @return array{merchant_name: string, merchant_city: string, nmid: string, is_valid_crc: bool}
     */
    public function parseMerchantInfo(string $payload): array
    {
        $payload = trim($payload);
        $tags = $this->parseTlv($payload);
        $merchantName = 'Merchant QRIS';
        $merchantCity = '';
        $nmid = '';

        foreach ($tags as $entry) {
            if ($entry['tag'] === '59') {
                $merchantName = $entry['value'];
            } elseif ($entry['tag'] === '60') {
                $merchantCity = $entry['value'];
            } elseif ($entry['tag'] === '51') {
                try {
                    foreach ($this->parseTlv($entry['value']) as $sub) {
                        if ($sub['tag'] === '02') {
                            $nmid = $sub['value'];
                        }
                    }
                } catch (\Throwable $e) {
                    // Ignore nested parse failure
                }
            }
        }

        $isValidCrc = false;
        if (strlen($payload) >= 8 && substr($payload, -8, 4) === '6304') {
            $expected = $this->crc16Ccitt(substr($payload, 0, -4));
            $actual = strtoupper(substr($payload, -4));
            $isValidCrc = hash_equals($expected, $actual);
        }

        return [
            'merchant_name' => $merchantName,
            'merchant_city' => $merchantCity,
            'nmid' => $nmid,
            'is_valid_crc' => $isValidCrc,
        ];
    }

    private function encodeTlv(string $tag, string $value): string
    {
        $len = str_pad((string) strlen($value), 2, '0', STR_PAD_LEFT);

        return $tag . $len . $value;
    }
}

