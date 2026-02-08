<?php

namespace Mirakmalsulton\LlmSql\Widgets;

class SimpleSqlWidget
{
    public static function render(string $actionUrl, $result, ?string $lastQuestion): string
    {
        $html = '<div style="max-width: 400px; border: 1px solid #ccc; border-radius: 8px; padding: 15px; font-family: sans-serif;">';
        $html .= '<h3 style="margin-top: 0;">AI SQL Assistant</h3>';
        $html .= '<form action="' . $actionUrl . '" method="POST">';

        if (function_exists('csrf_field')) {
            $html .= csrf_field();
        }

        $html .= '<div style="margin-bottom: 10px;">';
        $html .= '<textarea name="question" style="width: 100%; border: 1px solid #ddd; border-radius: 4px; padding: 8px;" placeholder="Ваш вопрос...">' . htmlspecialchars($lastQuestion) . '</textarea>';
        $html .= '</div>';
        $html .= '<button type="submit" style="background: #4f46e5; color: white; border: none; padding: 10px 15px; border-radius: 4px; cursor: pointer; width: 100%;">Сгенерировать</button>';
        $html .= '</form>';

        if ($result) {
            $html .= '<div style="margin-top: 20px; border-top: 1px solid #eee; padding-top: 10px;">';
            $html .= '<code style="display:block; background:#f4f4f4; padding:10px; font-size:11px;">' . htmlspecialchars($result['sql']) . '</code>';
            $html .= '<p style="font-size:13px; color:#666; font-style:italic;">' . htmlspecialchars($result['explanation']) . '</p>';
            $html .= '</div>';
        }

        $html .= '</div>';

        return $html;
    }

    public static function renderTable(array $headers, array $rows): string
    {
        if (empty($rows)) {
            return '<p style="color: #666; font-size: 13px;">Запрос не вернул данных.</p>';
        }

        $html = '<div style="overflow-x: auto; margin-top: 20px; border: 1px solid #eee; border-radius: 8px;">';
        $html .= '<table style="width: 100%; border-collapse: collapse; font-family: sans-serif; font-size: 13px; text-align: left;">';

        $html .= '<thead style="background: #f8fafc; border-bottom: 2px solid #e2e8f0;"><tr>';
        foreach ($headers as $header) {
            $html .= '<th style="padding: 10px; text-transform: uppercase; color: #64748b; font-weight: bold;">' . htmlspecialchars($header) . '</th>';
        }
        $html .= '</tr></thead>';

        $html .= '<tbody>';
        foreach ($rows as $row) {
            $html .= '<tr style="border-bottom: 1px solid #f1f5f9;">';
            foreach ($row as $value) {
                $html .= '<td style="padding: 10px; color: #334155;">' . htmlspecialchars($value ?? 'NULL') . '</td>';
            }
            $html .= '</tr>';
        }
        $html .= '</tbody></table></div>';

        return $html;
    }
}
