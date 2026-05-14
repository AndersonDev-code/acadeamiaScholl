<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <style>
        @page { margin: 1cm; }
        body { font-family: 'Helvetica', sans-serif; font-size: 9pt; color: #000; line-height: 1.2; }
        
        /* En-tête type ISPCB */
        .header-table { width: 100%; border: none; margin-bottom: 5px; }
        .header-table td { border: none; padding: 0; vertical-align: middle; text-align: center; }
        .header-text { font-size: 8pt; font-weight: bold; color: #1a5c38; }
        .header-subtext { font-size: 7pt; color: #333; font-style: italic; }
        
        .double-line { border-top: 3px double #28a745; margin: 10px 0; }
        
        .title { text-align: center; font-weight: bold; font-size: 13pt; text-decoration: underline; margin-bottom: 10px; }
        
        /* Infos contextuelles */
        .info-container { width: 100%; margin-bottom: 10px; }
        .info-container td { border: none; padding: 2px 0; font-size: 9pt; }

        /* Tableau des notes */
        table.main-table { width: 100%; border-collapse: collapse; }
        table.main-table th { background-color: #fff; border: 1px solid #000; padding: 5px; font-size: 8pt; }
        table.main-table td { border: 1px solid #000; padding: 4px; text-align: center; }
        .text-left { text-align: left !important; padding-left: 5px !important; }

        /* Pied de page */
        .footer-info { margin-top: 15px; width: 100%; }
        .legend { font-size: 8pt; font-weight: bold; margin-top: 10px; }
        .date-signature { float: right; text-align: center; margin-top: 10px; }
    </style>
</head>
<body>

    <table class="header-table">
        <tr>
            <td width="20%">
                <img src="data:image/png;base64,..." alt="Logo IUAB" style="height: 50px;"> </td>
            <td width="60%">
                <div class="header-text" style="text-transform: uppercase; color: #004a99;">Institut Supérieur Professionnel Catholique de Bertoua</div>
                <div class="header-text" style="font-size: 7pt;">HND - BTS - LICENCE ET MASTER PROFESSIONNELLE</div>
                <div class="header-subtext">Agrément N°21/03064/L/MINESUP/SG/DDES/SD-ESUP/SDA/LMN du 16 Juin 2021</div>
                <div style="font-size: 7pt; font-weight: bold;">Tél : 651 00 29 89 / 699 89 20 54  B.P : 40 Bertoua Yadémé</div>
            </td>
            <td width="20%">
                <img src="data:image/png;base64,..." alt="Logo ISPCB" style="height: 50px;">
            </td>
        </tr>
    </table>

    <div class="double-line"></div>

    <div class="title">PROCES-VERBAL DE LA SESSION NORMALE</div>
    
    <div style="text-align: center; margin-bottom: 10px;">
        Année académique: {{ $annee }}<br>
        <strong>Semestre:</strong> {{ $semestre == 's1' ? '1er Semestre' : '2e Semestre' }}<br>
        <strong>Matière:</strong> {{ $matiere->nom }}
    </div>

    <table class="info-container">
        <tr>
            <td>Spécialité: {{ strtoupper($matiere->niveau->specialite->nom ?? '') }}</td>
            <td style="text-align: right;">Niveau: {{ $matiere->niveau->nom }}</td>
        </tr>
    </table>

    <table class="main-table">
        <thead>
            <tr>
                <th width="30">N°</th>
                <th width="80">MATRICULE</th>
                <th>NOM(S) ET PRENOM(S)</th>
                <th width="40">CC</th>
                <th width="40">Exam</th>
                <th width="50">Note/20</th>
                <th width="40">MGP</th>
                <th width="40">Cote</th>
                <th width="60">Décision</th>
            </tr>
        </thead>
        <tbody>
            @foreach($etudiants as $index => $etudiant)
                @php 
                    $n = $notesExistantes[$etudiant->id] ?? null; 
                    $sem = $semestre; // Assure-toi que c'est bien 'semestre' envoyé par le contrôleur
                    
                    $cc = ($sem == 's1') ? ($n->s1_cc ?? 0) : ($n->s2_cc ?? 0);
                    $sn = ($sem == 's1') ? ($n->s1_sn ?? 0) : ($n->s2_sn ?? 0);
                    $moy = ($sem == 's1') ? ($n->s1_moyenne ?? 0) : ($n->s2_moyenne ?? 0);

                    if($moy >= 16) { $cote = 'A'; $mgp = '4,0'; $dec = 'CA'; }
                    elseif($moy >= 14) { $cote = 'B+'; $mgp = '3,3'; $dec = 'CA'; }
                    elseif($moy >= 12) { $cote = 'B-'; $mgp = '2,7'; $dec = 'CA'; }
                    elseif($moy >= 10) { $cote = 'C'; $mgp = '2,0'; $dec = 'CA'; }
                    elseif($moy >= 8)  { $cote = 'D'; $mgp = '0,8'; $dec = 'AJ'; }
                    else { $cote = 'E'; $mgp = '0,0'; $dec = 'EL'; }
                @endphp
                <tr>
                    <td>{{ $index + 1 }}</td>
                    <td>{{ $etudiant->matricule }}</td>
                    <td class="text-left">
                        {{ strtoupper($etudiant->user->name ?? '') }} {{ strtoupper($etudiant->user->prenom ?? '') }}
                    </td>
                    <td>{{ number_format($cc, 2, ',', ' ') }}</td>
                    <td>{{ number_format($sn, 2, ',', ' ') }}</td>
                    <td style="font-weight: bold;">{{ number_format($moy, 2, ',', ' ') }}</td>
                    <td>{{ $mgp }}</td>
                    <td>{{ $cote }}</td>
                    <td>{{ $dec }}</td>
                </tr>
            @endforeach {{-- L'erreur venait d'ici car un bloc au-dessus n'était pas fermé --}}
        </tbody>
    </table>

    <div class="footer-info">
        <div class="date-signature">
            Fait à BERTOUA, le {{ date('d/m/Y') }}<br>
            <strong>La Direction</strong>
        </div>
        
        <div class="legend">
            CA= CAPITALISE, &nbsp;&nbsp; AJ=AJOURNE, &nbsp;&nbsp; EL=ELIMINE
        </div>
    </div>

</body>
</html>