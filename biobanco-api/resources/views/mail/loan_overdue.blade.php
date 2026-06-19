<!DOCTYPE html>
<html lang="pt-PT">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Aviso: Empréstimo em Atraso</title>
    <style>
        body { margin: 0; padding: 0; background-color: #fef2f2; font-family: 'Segoe UI', Inter, system-ui, sans-serif; }
        .wrapper { max-width: 600px; margin: 40px auto; background: #ffffff; border-radius: 16px; overflow: hidden; box-shadow: 0 4px 24px rgba(0,0,0,0.08); }
        .header { background: #7f1d1d; padding: 32px 40px; text-align: center; }
        .header img { width: 48px; height: 48px; margin-bottom: 12px; }
        .header h1 { color: #fef2f2; font-size: 20px; font-weight: 700; margin: 0; letter-spacing: 0.02em; }
        .header p { color: #fca5a5; font-size: 13px; margin: 8px 0 0; }
        .body { padding: 32px 40px; color: #334155; font-size: 15px; line-height: 1.7; }
        .body p { margin: 0 0 16px; }
        .alert-box { background: #fef2f2; border-left: 4px solid #dc2626; border-radius: 8px; padding: 16px 20px; margin: 20px 0; }
        .alert-box strong { color: #991b1b; font-size: 14px; display: block; margin-bottom: 6px; }
        .alert-box span { color: #7f1d1d; font-size: 13px; }
        .details { background: #f8fafc; border-radius: 12px; padding: 20px; margin: 20px 0; }
        .details table { width: 100%; border-collapse: collapse; }
        .details td { padding: 8px 0; font-size: 14px; color: #475569; }
        .details td:first-child { width: 40%; font-weight: 600; color: #1e293b; }
        .details td strong { color: #0f172a; }
        .samples-tag { display: inline-block; background: #fee2e2; color: #991b1b; font-size: 12px; font-weight: 600; padding: 4px 10px; border-radius: 999px; margin: 2px; }
        .cta { text-align: center; margin: 28px 0 8px; }
        .cta a { display: inline-block; background: #dc2626; color: #ffffff; text-decoration: none; padding: 14px 28px; border-radius: 10px; font-size: 14px; font-weight: 600; }
        .urgent { background: #fef2f2; border: 1px solid #fecaca; border-radius: 8px; padding: 14px 18px; margin: 16px 0; font-size: 13px; color: #991b1b; }
        .footer { background: #f8fafc; padding: 24px 40px; text-align: center; border-top: 1px solid #e2e8f0; }
        .footer p { color: #94a3b8; font-size: 12px; margin: 0 0 6px; }
        .footer a { color: #64748b; text-decoration: none; }
    </style>
</head>
<body>
    <div class="wrapper">
        <div class="header">
            <svg xmlns="http://www.w3.org/2000/svg" width="48" height="48" viewBox="0 0 24 24" fill="none" stroke="#fca5a5" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
                <circle cx="12" cy="12" r="10"/>
                <line x1="12" y1="8" x2="12" y2="12"/>
                <line x1="12" y1="16" x2="12.01" y2="16"/>
            </svg>
            <h1>Empréstimo em Atraso</h1>
            <p>Biobanco MHN — Ação Urgente Necessária</p>
        </div>

        <div class="body">
            <p>Estimado(a) <strong>{{ $contactName }}</strong>,</p>
            <p>Informamos que o prazo de devolução das amostras emprestadas <strong>foi excedido</strong>. Solicitamos a regularização imediata desta situação.</p>

            <div class="alert-box">
                <strong>⚠ Atraso de {{ $daysDiff }} dia(s)</strong>
                <span>Data prevista de devolução: <strong>{{ $dueDateFormatted }}</strong> (já ultrapassada)</span>
            </div>

            <div class="urgent">
                <strong>Importante:</strong> A não devolução ou contacto para regularização no prazo de 5 dias úteis poderá resultar em notificação formal à instituição de origem e restrições futuras de acesso às amostras do biobanco.
            </div>

            <div class="details">
                <table>
                    <tr>
                        <td>Título / Ref.</td>
                        <td><strong>{{ $loan->title ?: 'Sem título' }}</strong></td>
                    </tr>
                    <tr>
                        <td>Emprestado a</td>
                        <td>{{ $loan->borrowed_to }}</td>
                    </tr>
                    <tr>
                        <td>Data do empréstimo</td>
                        <td>{{ $loan->loan_date?->format('d/m/Y') ?? '—' }}</td>
                    </tr>
                    <tr>
                        <td>Data prevista de devolução</td>
                        <td><strong style="color:#dc2626;">{{ $dueDateFormatted }}</strong></td>
                    </tr>
                    <tr>
                        <td>Amostras associadas</td>
                        <td>
                            @if($samplesList !== 'N/A')
                                <span class="samples-tag">{{ $samplesList }}</span>
                            @else
                                <span style="color:#94a3b8;">Nenhuma amostra registada</span>
                            @endif
                        </td>
                    </tr>
                    @if($loan->notes)
                    <tr>
                        <td>Notas originais</td>
                        <td>{{ $loan->notes }}</td>
                    </tr>
                    @endif
                </table>
            </div>

            <p>Por favor, contacte-nos urgentemente para agendar a devolução ou justificar a necessidade de prorrogação.</p>

            <div class="cta">
                <a href="mailto:biobanco@mhn.ac.mz?subject=RE: Empréstimo em atraso - {{ $loan->borrowed_to }}">Contactar Urgentemente</a>
            </div>
        </div>

        <div class="footer">
            <p><strong>Biobanco MHN</strong> — Museu de História Natural</p>
            <p>Este e-mail foi enviado automaticamente pelo sistema de gestão de empréstimos.</p>
            <p style="margin-top:8px; font-size:11px; color:#cbd5e1;">
                Se recebeu este e-mail por engano, por favor ignore-o.
            </p>
        </div>
    </div>
</body>
</html>