
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Nouvelle demande de contact</title>
</head>

<body style="margin:0; padding:0; background-color:#F8FBFD; font-family:Arial, Helvetica, sans-serif; color:#17212B;">

    <table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0"
           style="background-color:#F8FBFD; padding:35px 12px;">

        <tr>
            <td align="center">

                <table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0"
                       style="max-width:650px; background-color:#FFFFFF; border-radius:12px; overflow:hidden;">

                    {{-- EN-TÊTE --}}
                    <tr>
                        <td style="background-color:#008EC4; padding:30px 35px; text-align:center;">

                            <div style="font-size:13px; font-weight:bold; letter-spacing:2px; color:#EAF8FD; text-transform:uppercase;">
                                GEL SUD BÉNIN
                            </div>

                            <h1 style="margin:15px 0 5px; font-size:25px; line-height:1.4; color:#FFFFFF;">
                                Nouvelle demande de contact
                            </h1>

                            <p style="margin:0; font-size:14px; color:#EAF8FD;">
                                Une nouvelle personne souhaite entrer en contact avec votre équipe.
                            </p>

                        </td>
                    </tr>

                    {{-- CONTENU --}}
                    <tr>
                        <td style="padding:35px;">

                            <p style="margin:0 0 22px; font-size:15px; line-height:1.7; color:#475569;">
                                Bonjour,
                                <br><br>
                                Vous avez reçu une nouvelle demande depuis le formulaire de contact du site GEL Sud Bénin.
                                Voici les informations transmises :
                            </p>

                            {{-- INFORMATIONS DU VISITEUR --}}
                            <table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0"
                                   style="background-color:#F8FBFD; border:1px solid #E5EDF2; border-radius:8px;">

                                <tr>
                                    <td style="padding:18px 20px; border-bottom:1px solid #E5EDF2;">
                                        <div style="font-size:11px; font-weight:bold; color:#64748B; text-transform:uppercase; letter-spacing:1px;">
                                            Nom et prénom
                                        </div>
                                        <div style="margin-top:7px; font-size:15px; font-weight:bold; color:#17212B;">
                                            {{ $contactData['name'] }}
                                        </div>
                                    </td>
                                </tr>

                                <tr>
                                    <td style="padding:18px 20px; border-bottom:1px solid #E5EDF2;">
                                        <div style="font-size:11px; font-weight:bold; color:#64748B; text-transform:uppercase; letter-spacing:1px;">
                                            Adresse e-mail
                                        </div>
                                        <div style="margin-top:7px; font-size:15px; color:#008EC4;">
                                            <a href="mailto:{{ $contactData['email'] }}"
                                               style="color:#008EC4; text-decoration:none;">
                                                {{ $contactData['email'] }}
                                            </a>
                                        </div>
                                    </td>
                                </tr>

                                <tr>
                                    <td style="padding:18px 20px; border-bottom:1px solid #E5EDF2;">
                                        <div style="font-size:11px; font-weight:bold; color:#64748B; text-transform:uppercase; letter-spacing:1px;">
                                            Téléphone
                                        </div>
                                        <div style="margin-top:7px; font-size:15px; color:#17212B;">
                                            {{ $contactData['phone'] ?: 'Non renseigné' }}
                                        </div>
                                    </td>
                                </tr>

                                <tr>
                                    <td style="padding:18px 20px;">
                                        <div style="font-size:11px; font-weight:bold; color:#64748B; text-transform:uppercase; letter-spacing:1px;">
                                            Sujet de la demande
                                        </div>
                                        <div style="margin-top:7px; font-size:15px; font-weight:bold; color:#17212B;">
                                            {{ $contactData['subject'] }}
                                        </div>
                                    </td>
                                </tr>

                            </table>

                            {{-- MESSAGE --}}
                            <div style="margin-top:28px;">

                                <h2 style="margin:0 0 12px; font-size:17px; color:#17212B;">
                                    Message du visiteur
                                </h2>

                                <div style="padding:20px; background-color:#EAF8FD; border-left:4px solid #00A8E8; border-radius:5px; font-size:14px; line-height:1.8; color:#334155;">
                                    {!! nl2br(e($contactData['message'])) !!}
                                </div>

                            </div>

                            {{-- ACTION --}}
                            <div style="margin-top:30px; text-align:center;">

                                <a href="mailto:{{ $contactData['email'] }}"
                                   style="display:inline-block; padding:13px 25px; background-color:#00A8E8; color:#FFFFFF; font-size:14px; font-weight:bold; text-decoration:none; border-radius:6px;">
                                    Répondre à cette demande
                                </a>

                            </div>

                        </td>
                    </tr>

                    {{-- PIED DE PAGE --}}
                    <tr>
                        <td style="padding:22px 30px; background-color:#F1F7FA; text-align:center;">

                            <p style="margin:0; font-size:13px; font-weight:bold; color:#008EC4;">
                                GEL Sud Bénin
                            </p>

                            <p style="margin:8px 0 0; font-size:12px; line-height:1.6; color:#64748B;">
                                Plateforme d'accompagnement et d'insertion professionnelle,
                                d'entrepreneuriat et de développement des entreprises.
                            </p>

                            <p style="margin:12px 0 0; font-size:11px; color:#94A3B8;">
                                Ce message a été envoyé automatiquement depuis le formulaire de contact du site.
                            </p>

                        </td>
                    </tr>

                </table>

            </td>
        </tr>

    </table>

</body>
</html>
