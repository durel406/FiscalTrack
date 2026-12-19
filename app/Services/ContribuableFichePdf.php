<?php

namespace App\Services;

/**
 * Génère le fichier PDF complet de la fiche d'un contribuable en PDF 1.4 natif.
 */
class ContribuableFichePdf
{
    private $pages = [];
    private $currentStream = '';
    private $y = 780.0;

    private const PAGE_WIDTH = 595.28;
    private const PAGE_HEIGHT = 841.89;
    private const MARGIN_X = 40.0;
    private const CONTENT_WIDTH = 515.28;
    private const BOTTOM_LIMIT = 56.0;

    /**
     * Generates a complete PDF binary document for a taxpayer's dossier.
     */
    public function render(array $payload): string
    {
        $this->pages = [];
        $this->startNewPage(false);

        $c = $payload['contribuable'] ?? [];
        $summary = $payload['summary'] ?? [];
        $obligations = $payload['obligations'] ?? [];
        $alerts = $payload['alerts'] ?? [];
        $documents = $payload['documents'] ?? [];
        $downloads = $payload['downloads'] ?? [];
        $account = $payload['account'] ?? null;

        $nom = $this->val($c['nom_raison_sociale'] ?? ($c['nom'] ?? null));
        $statutLabel = ($c['statut'] ?? 'active') === 'active' ? 'Actif' : 'Suspendu';

        // Banner header
        $this->drawRect(self::MARGIN_X, 742.0, self::CONTENT_WIDTH, 58.0, [0.133, 0.224, 0.404]);
        $this->drawText(self::MARGIN_X + 16, 777.0, 'FISCALTRACK — FICHE COMPLETE DU CONTRIBUABLE', 13.0, true, [1, 1, 1]);
        $this->drawText(
            self::MARGIN_X + 16,
            757.0,
            $this->truncate($nom.'  |  Statut : '.$statutLabel.'  |  Edition du '.date('d/m/Y H:i'), 95),
            9.0,
            false,
            [0.86, 0.90, 0.96]
        );
        $this->y = 724.0;

        // 1. Identification & Coordonnées
        $this->drawSectionHeader('1. Informations generales et coordonnees');
        $infoRows = [
            ['Nom / Raison sociale', $nom, 'Prenom / Sigle', $this->val($c['prenom_sigle'] ?? null)],
            ['NIU', $this->val($c['niu'] ?? null), 'E-mail', $this->val($c['email'] ?? null)],
            ['Telephone', $this->val($c['tel'] ?? null), 'Statut', $statutLabel],
            ['Activite principale', $this->val($c['activite_principale'] ?? null), 'Regime / Classe', $this->val($c['regime'] ?? null)],
            ['Categorie', $this->val($c['cat'] ?? null), 'Organisme', $this->val($c['organisme'] ?? null)],
            ['Centre de rattachement', $this->val($c['centre_rattachement'] ?? null), 'Ville', $this->val($c['ville'] ?? null)],
            ['Quartier', $this->val($c['quartier'] ?? null), 'Lieux-dit / Lieu', $this->val(($c['lieux_dit'] ?? '') !== '' ? $c['lieux_dit'] : ($c['lieu'] ?? null))],
            [
                'Compte portail',
                $account ? ($account['email'].' ('.($account['status'] === 'active' ? 'Actif' : 'Suspendu').')') : 'Aucun compte lie',
                'Date d\'ajout',
                ! empty($c['created_at']) ? date('d/m/Y', strtotime((string) $c['created_at'])) : '-',
            ],
        ];
        foreach ($infoRows as $row) {
            $this->drawKeyValuePairRow($row[0], $row[1], $row[2], $row[3]);
        }
        $this->drawFullWidthField('Lien de verification des obligations', $this->val($c['lien_verification'] ?? null));
        $this->y -= 8;

        // 2. Synthèse
        $this->drawSectionHeader('2. Synthese du suivi');
        $summaryLine = sprintf(
            'Obligations : %d   |   En attente : %d   |   En retard : %d   |   Echeance <= 7j : %d   |   Cloturees : %d   |   Alertes : %d   |   Documents : %d',
            (int) ($summary['obligations_total'] ?? count($obligations)),
            (int) ($summary['obligations_en_attente'] ?? 0),
            (int) ($summary['obligations_en_retard'] ?? 0),
            (int) ($summary['obligations_proches'] ?? 0),
            (int) ($summary['obligations_cloturees'] ?? 0),
            (int) ($summary['alerts_count'] ?? count($alerts)),
            (int) ($summary['documents_count'] ?? count($documents))
        );
        $this->drawWrappedText($summaryLine, 9.0, false, [0.16, 0.21, 0.30]);
        $this->y -= 10;

        // 3. Obligations
        $this->drawSectionHeader('3. Obligations fiscales et sociales ('.count($obligations).')');
        if (empty($obligations)) {
            $this->drawWrappedText('Aucune obligation enregistree pour ce contribuable.', 9.0, false, [0.45, 0.50, 0.60]);
        } else {
            foreach ($obligations as $idx => $obl) {
                $statutMap = [
                    'a_declarer' => 'A declarer',
                    'penalite' => 'En retard',
                    'declare' => 'Declare',
                    'justificatif_depose' => 'Justificatif depose',
                ];
                $eff = $obl['statut_effectif'] ?? ($obl['statut'] ?? 'a_declarer');
                $statutTxt = $statutMap[$eff] ?? $eff;
                $montantTxt = isset($obl['montant']) && $obl['montant'] !== null
                    ? number_format((int) $obl['montant'], 0, ',', ' ').' FCFA'
                    : '-';
                $echeanceTxt = ! empty($obl['date_limite']) ? date('d/m/Y', strtotime($obl['date_limite'])) : '-';
                $depotTxt = ! empty($obl['date_depot']) ? date('d/m/Y', strtotime($obl['date_depot'])) : '-';
                $justifTxt = ! empty($obl['has_justificatif']) ? 'Oui' : 'Manquant';

                $titleLine = sprintf(
                    '%d. %s — %s %s  [%s]',
                    $idx + 1,
                    $this->val($obl['type_nom'] ?? null),
                    $this->val($obl['periode_label'] ?? ($obl['periode'] ?? null)),
                    $this->val($obl['annee'] ?? null),
                    $statutTxt
                );
                $metaLine = sprintf(
                    '   Organisme : %s  |  Echeance : %s  |  Depot : %s  |  Montant : %s  |  Justificatif : %s',
                    $this->val($obl['organisme'] ?? null),
                    $echeanceTxt,
                    $depotTxt,
                    $montantTxt,
                    $justifTxt
                );
                $this->ensureSpace(30.0);
                $this->drawWrappedText($titleLine, 9.2, true, [0.13, 0.22, 0.40]);
                $this->drawWrappedText($metaLine, 8.5, false, [0.35, 0.40, 0.50]);
                $this->y -= 3;
            }
        }
        $this->y -= 8;

        // 4. Alertes & notifications
        $this->drawSectionHeader('4. Alertes et notifications ('.count($alerts).')');
        if (empty($alerts)) {
            $this->drawWrappedText('Aucune alerte associee a ce contribuable.', 9.0, false, [0.45, 0.50, 0.60]);
        } else {
            foreach ($alerts as $idx => $alert) {
                $typeLabels = [
                    'retard' => 'RETARD',
                    'aujourdhui' => 'AUJOURD\'HUI',
                    'proche' => 'ECHEANCE PROCHE',
                ];
                $tKey = $alert['type'] ?? '';
                $tLabel = $typeLabels[$tKey] ?? strtoupper((string) $tKey ?: 'ALERTE');
                $luLabel = ! empty($alert['unread']) ? 'Non lue' : 'Lue';
                $head = sprintf(
                    '%d. [%s] %s (%s - %s)',
                    $idx + 1,
                    $tLabel,
                    $this->val($alert['title'] ?? null),
                    $this->val($alert['when'] ?? null),
                    $luLabel
                );
                $this->ensureSpace(28.0);
                $this->drawWrappedText($head, 9.0, true, $tKey === 'retard' ? [0.72, 0.25, 0.25] : [0.13, 0.22, 0.40]);
                if (! empty($alert['text'])) {
                    $this->drawWrappedText('   '.$alert['text'], 8.5, false, [0.30, 0.35, 0.45]);
                }
                $this->y -= 3;
            }
        }
        $this->y -= 8;

        // 5. Documents GED & Téléchargements
        $this->drawSectionHeader('5. Documents associes ('.count($documents).') et telechargements ('.count($downloads).')');
        if (empty($documents)) {
            $this->drawWrappedText('Aucun document associe.', 9.0, false, [0.45, 0.50, 0.60]);
        } else {
            foreach ($documents as $idx => $doc) {
                $docLine = sprintf(
                    '%d. %s  (%s)  |  Ajout : %s  |  Fichier : %s',
                    $idx + 1,
                    $this->val($doc['nom'] ?? null),
                    $this->val($doc['type'] ?? null),
                    $this->val($doc['date'] ?? null),
                    ! empty($doc['hasFile']) ? $this->val($doc['fileName'] ?? 'Joint') : 'Aucun'
                );
                $this->drawWrappedText($docLine, 8.8, false, [0.16, 0.21, 0.30]);
            }
        }

        if (! empty($downloads)) {
            $this->y -= 4;
            $this->drawWrappedText('Historique recent des telechargements :', 9.0, true, [0.13, 0.22, 0.40]);
            foreach ($downloads as $dl) {
                $this->drawWrappedText(
                    '   - '.$this->val($dl['document'] ?? null).' (le '.$this->val($dl['downloaded_at'] ?? null).')',
                    8.5,
                    false,
                    [0.35, 0.40, 0.50]
                );
            }
        }

        $this->pages[] = $this->currentStream;

        return $this->compilePdf();
    }

    /** Ouvre une nouvelle page A4 dans le flux PDF. */
    private function startNewPage(bool $savePrevious = true): void
    {
        if ($savePrevious && $this->currentStream !== '') {
            $this->pages[] = $this->currentStream;
        }
        $this->currentStream = '';
        $this->y = 790.0;
    }

    /** Passe à une nouvelle page si la hauteur restante est insuffisante. */
    private function ensureSpace(float $needed): void
    {
        if (($this->y - $needed) < self::BOTTOM_LIMIT) {
            $this->startNewPage(true);
        }
    }

    /** Dessine un bandeau de titre de section. */
    private function drawSectionHeader(string $title): void
    {
        $this->ensureSpace(34.0);
        $this->drawRect(self::MARGIN_X, $this->y - 16.0, self::CONTENT_WIDTH, 20.0, [0.941, 0.937, 0.969]);
        $this->drawText(self::MARGIN_X + 8, $this->y - 10.0, $title, 10.0, true, [0.133, 0.224, 0.404]);
        $this->y -= 28.0;
    }

    /** Dessine une ligne d'informations à deux colonnes (clé/valeur). */
    private function drawKeyValuePairRow(string $k1, string $v1, string $k2, string $v2): void
    {
        $colW = (self::CONTENT_WIDTH - 12.0) / 2.0;
        $lines1 = $this->wrapText($v1, $colW - 10, 8.8);
        $lines2 = $this->wrapText($v2, $colW - 10, 8.8);
        $rowLines = max(count($lines1), count($lines2), 1);
        $needed = 14.0 + ($rowLines * 11.0);
        $this->ensureSpace($needed);

        $x1 = self::MARGIN_X;
        $x2 = self::MARGIN_X + $colW + 12.0;

        $this->drawText($x1, $this->y, $k1, 7.6, true, [0.45, 0.50, 0.60]);
        $this->drawText($x2, $this->y, $k2, 7.6, true, [0.45, 0.50, 0.60]);
        $this->y -= 11.0;

        for ($i = 0; $i < $rowLines; $i++) {
            if (isset($lines1[$i])) {
                $this->drawText($x1, $this->y, $lines1[$i], 8.8, false, [0.13, 0.18, 0.27]);
            }
            if (isset($lines2[$i])) {
                $this->drawText($x2, $this->y, $lines2[$i], 8.8, false, [0.13, 0.18, 0.27]);
            }
            $this->y -= 11.0;
        }
        $this->y -= 3.0;
    }

    /** Dessine un champ pleine largeur (ex. URL de vérification). */
    private function drawFullWidthField(string $label, string $value): void
    {
        $lines = $this->wrapText($value, self::CONTENT_WIDTH - 10, 8.8);
        $needed = 14.0 + (count($lines) * 11.0);
        $this->ensureSpace($needed);

        $this->drawText(self::MARGIN_X, $this->y, $label, 7.6, true, [0.45, 0.50, 0.60]);
        $this->y -= 11.0;
        foreach ($lines as $line) {
            $this->drawText(self::MARGIN_X, $this->y, $line, 8.8, false, [0.13, 0.18, 0.27]);
            $this->y -= 11.0;
        }
        $this->y -= 3.0;
    }

    private function drawWrappedText(string $text, float $fontSize, bool $bold, array $rgb): void
    {
        $lines = $this->wrapText($text, self::CONTENT_WIDTH - 6, $fontSize);
        $lineHeight = $fontSize + 3.2;
        foreach ($lines as $line) {
            $this->ensureSpace($lineHeight + 2.0);
            $this->drawText(self::MARGIN_X, $this->y, $line, $fontSize, $bold, $rgb);
            $this->y -= $lineHeight;
        }
    }

    private function drawRect(float $x, float $y, float $w, float $h, array $rgb): void
    {
        $this->currentStream .= sprintf(
            "%.3F %.3F %.3F rg\n%.2F %.2F %.2F %.2F re f\n",
            $rgb[0],
            $rgb[1],
            $rgb[2],
            $x,
            $y,
            $w,
            $h
        );
    }

    private function drawText(float $x, float $y, string $text, float $fontSize, bool $bold, array $rgb): void
    {
        $font = $bold ? 'F2' : 'F1';
        $encoded = $this->encodePdfText($text);
        $this->currentStream .= sprintf(
            "BT\n/%.3s %.2F Tf\n%.3F %.3F %.3F rg\n1 0 0 1 %.2F %.2F Tm\n(%s) Tj\nET\n",
            $font,
            $fontSize,
            $rgb[0],
            $rgb[1],
            $rgb[2],
            $x,
            $y,
            $encoded
        );
    }

    private function wrapText(string $text, float $maxWidthPt, float $fontSize): array
    {
        $clean = trim(preg_replace('/\s+/u', ' ', $text) ?? '');
        if ($clean === '') {
            return ['-'];
        }
        $avgCharPt = $fontSize * 0.52;
        $maxChars = max(16, (int) floor($maxWidthPt / $avgCharPt));
        $words = preg_split('/\s+/u', $clean) ?: [$clean];
        $lines = [];
        $current = '';

        foreach ($words as $word) {
            if (mb_strlen($word, 'UTF-8') > $maxChars) {
                if ($current !== '') {
                    $lines[] = $current;
                    $current = '';
                }
                while (mb_strlen($word, 'UTF-8') > $maxChars) {
                    $lines[] = mb_substr($word, 0, $maxChars, 'UTF-8');
                    $word = mb_substr($word, $maxChars, null, 'UTF-8');
                }
                $current = $word;
                continue;
            }

            $candidate = $current === '' ? $word : $current.' '.$word;
            if (mb_strlen($candidate, 'UTF-8') <= $maxChars) {
                $current = $candidate;
            } else {
                $lines[] = $current;
                $current = $word;
            }
        }
        if ($current !== '') {
            $lines[] = $current;
        }

        return $lines ?: ['-'];
    }

    private function encodePdfText(string $text): string
    {
        $converted = @iconv('UTF-8', 'Windows-1252//TRANSLIT//IGNORE', $text);
        if ($converted === false) {
            $converted = mb_convert_encoding($text, 'Windows-1252', 'UTF-8');
        }

        return strtr($converted, [
            '\\' => '\\\\',
            '(' => '\\(',
            ')' => '\\)',
            "\r" => ' ',
            "\n" => ' ',
        ]);
    }

    private function val($value): string
    {
        if ($value === null || $value === '') {
            return '-';
        }

        return (string) $value;
    }

    private function truncate(string $text, int $max): string
    {
        if (mb_strlen($text, 'UTF-8') <= $max) {
            return $text;
        }

        return mb_substr($text, 0, $max - 3, 'UTF-8').'...';
    }

    /** Assemble les objets PDF, la table xref et retourne le binaire final. */
    private function compilePdf(): string
    {
        $totalPages = count($this->pages);
        $objects = [];
        $pageObjectIds = [];

        $objects[1] = "<< /Type /Catalog /Pages 2 0 R >>";
        $objects[3] = "<< /Type /Font /Subtype /Type1 /BaseFont /Helvetica /Encoding /WinAnsiEncoding >>";
        $objects[4] = "<< /Type /Font /Subtype /Type1 /BaseFont /Helvetica-Bold /Encoding /WinAnsiEncoding >>";

        $nextId = 5;
        foreach ($this->pages as $index => $stream) {
            $pageNum = $index + 1;
            $footer = sprintf(
                "BT\n/F1 8.00 Tf\n0.500 0.550 0.650 rg\n1 0 0 1 %.2F 28.00 Tm\n(%s) Tj\nET\n",
                self::MARGIN_X,
                $this->encodePdfText("FiscalTrack - Fiche contribuable - Page {$pageNum} / {$totalPages}")
            );
            $fullStream = $stream.$footer;
            $contentId = $nextId++;
            $pageId = $nextId++;
            $pageObjectIds[] = $pageId;

            $objects[$contentId] = "<< /Length ".strlen($fullStream)." >>\nstream\n".$fullStream."endstream";
            $objects[$pageId] = sprintf(
                "<< /Type /Page /Parent 2 0 R /MediaBox [0 0 %.2F %.2F] /Resources << /Font << /F1 3 0 R /F2 4 0 R >> >> /Contents %d 0 R >>",
                self::PAGE_WIDTH,
                self::PAGE_HEIGHT,
                $contentId
            );
        }

        $kids = implode(' ', array_map(function ($id) {
            return $id.' 0 R';
        }, $pageObjectIds));
        $objects[2] = "<< /Type /Pages /Kids [{$kids}] /Count {$totalPages} >>";
        ksort($objects);

        $pdf = "%PDF-1.4\n%\xE2\xE3\xCF\xD3\n";
        $offsets = [0 => 0];

        foreach ($objects as $id => $body) {
            $offsets[$id] = strlen($pdf);
            $pdf .= $id." 0 obj\n".$body."\nendobj\n";
        }

        $xrefOffset = strlen($pdf);
        $count = count($objects) + 1;
        $pdf .= "xref\n0 {$count}\n";
        $pdf .= "0000000000 65535 f \n";
        for ($i = 1; $i < $count; $i++) {
            $pdf .= sprintf("%010d 00000 n \n", $offsets[$i]);
        }
        $pdf .= "trailer\n<< /Size {$count} /Root 1 0 R >>\nstartxref\n{$xrefOffset}\n%%EOF";

        return $pdf;
    }
}
