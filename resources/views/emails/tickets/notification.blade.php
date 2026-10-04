<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $ticket->number }} - AYWA</title>
</head>
<body style="font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Helvetica, Arial, sans-serif; background-color: #F8FAFC; color: #1E293B; margin: 0; padding: 24px;">
    <table role="presentation" width="100%" cellspacing="0" cellpadding="0" style="max-width: 600px; margin: 0 auto; background-color: #FFFFFF; border-radius: 16px; border: 1px solid #E2E8F0; overflow: hidden; box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05);">
        <tr>
            <td style="padding: 24px 32px; background: #059669; color: #FFFFFF; text-align: center;">
                <h2 style="margin: 0; font-size: 1.5rem; font-weight: 800; letter-spacing: -0.5px;">AYWA</h2>
                <p style="margin: 4px 0 0 0; font-size: 0.85rem; opacity: 0.9;">Système Intelligent de File d'Attente</p>
            </td>
        </tr>
        <tr>
            <td style="padding: 32px;">
                <div style="text-align: center; margin-bottom: 24px;">
                    <span style="font-size: 0.85rem; font-weight: 700; text-transform: uppercase; color: #64748B; letter-spacing: 1px;">Votre numéro de ticket</span>
                    <div style="font-size: 3.5rem; font-weight: 900; color: #059669; margin: 8px 0; line-height: 1;">
                        {{ $ticket->number }}
                    </div>
                    <span style="font-family: monospace; font-size: 0.85rem; color: #94A3B8; background: #F1F5F9; padding: 4px 8px; border-radius: 6px;">
                        {{ $ticket->tracking_code }}
                    </span>
                </div>

                <div style="background-color: #F8FAFC; border: 1px solid #E2E8F0; border-radius: 12px; padding: 20px; margin-bottom: 24px; text-align: center;">
                    @if($type === 'called')
                        <h3 style="margin: 0 0 8px 0; color: #D97706; font-size: 1.25rem; font-weight: 800;">🔔 C'est votre tour !</h3>
                        <p style="margin: 0; font-size: 1rem; color: #334155;">
                            Votre ticket est actuellement appelé au guichet. Veuillez vous présenter immédiatement.
                        </p>
                    @elseif($type === 'imminent')
                        <h3 style="margin: 0 0 8px 0; color: #DC2626; font-size: 1.2rem; font-weight: 800;">⚡ Votre tour est imminent !</h3>
                        <p style="margin: 0; font-size: 0.95rem; color: #334155;">
                            Il ne reste plus qu'<strong>une personne</strong> devant vous. Rejoignez la salle d'attente.
                        </p>
                    @elseif($type === 'preparing')
                        <h3 style="margin: 0 0 8px 0; color: #2563EB; font-size: 1.15rem; font-weight: 800;">🚗 Préparez votre déplacement</h3>
                        <p style="margin: 0; font-size: 0.95rem; color: #334155;">
                            Plus que <strong>~{{ $payload['waiting_before'] ?? 5 }} personnes</strong> avant vous. Nous vous conseillons de vous mettre en route.
                        </p>
                    @elseif($type === 'approaching')
                        <h3 style="margin: 0 0 8px 0; color: #0D9488; font-size: 1.15rem; font-weight: 800;">ℹ️ Votre tour approche</h3>
                        <p style="margin: 0; font-size: 0.95rem; color: #334155;">
                            Environ <strong>{{ $payload['waiting_before'] ?? 20 }} personnes</strong> devant vous dans la file.
                        </p>
                    @else
                        <h3 style="margin: 0 0 8px 0; color: #059669; font-size: 1.15rem; font-weight: 800;">Ticket confirmé</h3>
                        <p style="margin: 0; font-size: 0.95rem; color: #334155;">
                            Votre ticket a été pris avec succès. Suivez votre progression en temps réel ci-dessous.
                        </p>
                    @endif

                    @if(!empty($payload['estimated_wait_minutes']))
                        <div style="margin-top: 16px; padding-top: 12px; border-top: 1px dashed #CBD5E1; font-size: 0.9rem; color: #64748B;">
                            Temps d'attente estimé : <strong style="color: #0F172A;">~{{ $payload['estimated_wait_minutes'] }} min</strong>
                        </div>
                    @endif
                </div>

                <div style="text-align: center; margin: 32px 0;">
                    <a href="{{ $trackingUrl }}" style="display: inline-block; background-color: #059669; color: #FFFFFF; font-weight: 700; font-size: 0.95rem; text-decoration: none; padding: 14px 28px; border-radius: 12px; box-shadow: 0 4px 6px -1px rgba(5, 150, 105, 0.3);">
                        Suivre mon ticket en direct
                    </a>
                </div>

                <p style="font-size: 0.8rem; color: #94A3B8; text-align: center; margin: 0;">
                    Ce message automatique a été envoyé par le service AYWA. Vous n'avez pas besoin de créer de compte.
                </p>
            </td>
        </tr>
    </table>
</body>
</html>
