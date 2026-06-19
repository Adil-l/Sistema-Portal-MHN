<!DOCTYPE html>
<html lang="pt">
<head>
    <meta charset="utf-8">
    <title>{{ $reply->subject }}</title>
</head>
<body style="margin:0;padding:28px;background:linear-gradient(180deg,#f8fafc 0%,#eef4f8 100%);color:#0f172a;font-family:Arial,Helvetica,sans-serif;">
    <div style="max-width:720px;margin:0 auto;background:#ffffff;border:1px solid #dbe4ee;border-radius:24px;overflow:hidden;box-shadow:0 24px 60px rgba(15,23,42,.08);">
        <div style="padding:28px 28px 22px;background:linear-gradient(135deg,#0f4c3a 0%,#123f35 100%);color:#ffffff;">
            <p style="margin:0 0 10px;font-size:12px;letter-spacing:.14em;text-transform:uppercase;opacity:.82;">Biobanco MHN · Resposta de contacto</p>
            <h1 style="margin:0;font-size:26px;line-height:1.2;font-weight:800;">{{ $reply->subject }}</h1>
            <p style="margin:12px 0 0;font-size:14px;line-height:1.7;opacity:.9;">
                Resposta enviada por {{ $repliedByName ?: 'a equipa do Biobanco' }} para {{ $contact->name }}.
            </p>
        </div>

        <div style="padding:28px;">
            <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(180px,1fr));gap:12px;margin-bottom:24px;">
                <div style="padding:16px;border-radius:18px;background:#f8fafc;border:1px solid #e2e8f0;">
                    <p style="margin:0 0 6px;font-size:11px;letter-spacing:.14em;text-transform:uppercase;color:#64748b;font-weight:700;">Contacto</p>
                    <p style="margin:0;font-size:15px;line-height:1.5;font-weight:700;color:#0f172a;">{{ $contact->name }}</p>
                    <p style="margin:6px 0 0;font-size:13px;line-height:1.5;color:#475569;">{{ $contact->email }}</p>
                </div>
                @if($contact->subject)
                    <div style="padding:16px;border-radius:18px;background:#f8fafc;border:1px solid #e2e8f0;">
                        <p style="margin:0 0 6px;font-size:11px;letter-spacing:.14em;text-transform:uppercase;color:#64748b;font-weight:700;">Assunto original</p>
                        <p style="margin:0;font-size:15px;line-height:1.5;font-weight:700;color:#0f172a;">{{ $contact->subject }}</p>
                    </div>
                @endif
                <div style="padding:16px;border-radius:18px;background:#f8fafc;border:1px solid #e2e8f0;">
                    <p style="margin:0 0 6px;font-size:11px;letter-spacing:.14em;text-transform:uppercase;color:#64748b;font-weight:700;">Origem</p>
                    <p style="margin:0;font-size:15px;line-height:1.5;font-weight:700;color:#0f172a;">{{ ucfirst(str_replace('_', ' ', $contact->type)) }}</p>
                </div>
            </div>

            <div style="padding:22px 24px;border-radius:20px;background:linear-gradient(180deg,#f8fafc 0%,#eef4f8 100%);border:1px solid #dbe4ee;">
                <p style="margin:0 0 12px;font-size:12px;letter-spacing:.14em;text-transform:uppercase;color:#0f4c3a;font-weight:800;">Mensagem da equipa</p>
                <p style="margin:0;white-space:pre-line;font-size:16px;line-height:1.8;color:#0f172a;">{{ $reply->message }}</p>
            </div>

            <div style="margin-top:18px;padding:16px 18px;border-radius:18px;background:#f1f5f9;border:1px dashed #cbd5e1;color:#475569;font-size:13px;line-height:1.7;">
                Este e-mail foi enviado em resposta ao contacto registado com o endereço {{ $contact->email }}. Se precisar de continuar a conversa, responda a este e-mail ou volte a contactar a equipa do Biobanco.
            </div>
        </div>
    </div>
</body>
</html>
