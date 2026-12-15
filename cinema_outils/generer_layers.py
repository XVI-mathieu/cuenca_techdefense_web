# -*- coding: utf-8 -*-
"""
Génère les calques SVG de la scène « La base de nuit » (accueil cinématique TechDefense).

    python generer_layers.py <dossier de sortie>      ex. ../"cuenca_techdefense - v_3 (en ligne)"/public/images/cinema

Tous les calques sont des PLACEHOLDERS dessinés par code : les remplacer par des illustrations de
production en gardant le même nom de fichier, le même ratio maître et les mêmes ancres
(voir MANIFESTE.md). Aucun texte dans les images.
"""
import math
import os
import random
import sys

# Ratio maître 16:9 avec 20 % de bleed : la zone « sûre » 1920x1080 est centrée dans 2304x1296.
W, H = 2304, 1296
HORIZON = 742            # y de la ligne d'horizon dans le repère maître
CX = W // 2

# Palette de la scène (dérivée du bleu marine du site #002395 et du rouge #ED2939)
NUIT = '#060b1e'
BLEU_NUIT = '#0d1a3e'
ACIER = '#3d5792'
ACIER_CLAIR = '#7186b0'
CHAUD = '#c58f7a'        # unique lumière chaude : lueur d'horizon
CHAUD_VIF = '#ff7a52'
ROUGE = '#ED2939'


def svg(vb_w, vb_h, corps, defs='', titre=None, extra=''):
    t = '<title>%s</title>' % titre if titre else ''
    return ('<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 %d %d" width="%d" height="%d"%s>%s'
            '<defs>%s</defs>%s</svg>\n' % (vb_w, vb_h, vb_w, vb_h, extra, t, defs, corps))


def ecrire(dossier, nom, contenu):
    with open(os.path.join(dossier, nom), 'w', encoding='utf-8') as f:
        f.write(contenu)
    print('  ', nom, len(contenu) // 1024, 'Ko')


# ------------------------------------------------------------------ 00 ciel
def ciel():
    rnd = random.Random(11)
    etoiles = []
    for _ in range(90):
        x, y = rnd.uniform(0, W), rnd.uniform(0, HORIZON * 0.62)
        r = rnd.choice([0.8, 1.0, 1.2, 1.6])
        o = rnd.uniform(0.25, 0.85) * (1 - y / (HORIZON * 0.7))
        etoiles.append('<circle cx="%.1f" cy="%.1f" r="%.1f" fill="#cfe0ff" opacity="%.2f"/>' % (x, y, r, max(o, 0.08)))
    nuages = []
    for (x, y, rx, ry, col, op) in [
        (560, 470, 520, 11, '#8da0c8', .16), (1700, 520, 640, 13, '#8da0c8', .14),
        (1100, 610, 760, 12, '#b8a0a6', .20), (350, 665, 420, 9, '#e9a089', .22),
        (1850, 690, 520, 10, '#e9a089', .24), (1250, 705, 900, 8, '#f0b090', .20)]:
        nuages.append('<ellipse cx="%d" cy="%d" rx="%d" ry="%d" fill="%s" opacity="%.2f" filter="url(#flou)"/>' % (x, y, rx, ry, col, op))
    defs = (
        '<linearGradient id="ciel" x1="0" y1="0" x2="0" y2="1">'
        '<stop offset="0" stop-color="%s"/><stop offset=".25" stop-color="%s"/>'
        '<stop offset=".42" stop-color="#1e3263"/><stop offset=".52" stop-color="%s"/>'
        '<stop offset=".555" stop-color="%s"/><stop offset=".572" stop-color="%s"/>'
        '<stop offset=".58" stop-color="#2a3a68"/><stop offset="1" stop-color="#0c142e"/></linearGradient>'
        '<radialGradient id="lueur" cx=".5" cy=".5" r=".5">'
        '<stop offset="0" stop-color="%s" stop-opacity=".55"/><stop offset=".55" stop-color="%s" stop-opacity=".16"/>'
        '<stop offset="1" stop-color="%s" stop-opacity="0"/></radialGradient>'
        '<filter id="flou" x="-20%%" y="-400%%" width="140%%" height="900%%"><feGaussianBlur stdDeviation="14"/></filter>'
    ) % (NUIT, BLEU_NUIT, ACIER, ACIER_CLAIR, CHAUD, CHAUD_VIF, CHAUD_VIF, CHAUD_VIF)
    corps = (
        '<rect width="%d" height="%d" fill="url(#ciel)"/>' % (W, H) +
        ''.join(etoiles) +
        '<ellipse cx="%d" cy="%d" rx="1000" ry="260" fill="url(#lueur)"/>' % (CX, HORIZON + 6) +
        ''.join(nuages))
    return svg(W, H, corps, defs, 'Ciel de crépuscule')


# ------------------------------------------------------------------ 10 horizon
def horizon():
    rnd = random.Random(23)
    base = HORIZON + 40
    # crête lointaine
    pts = [(0, base)]
    x = 0
    y = HORIZON - 30
    while x <= W:
        y = HORIZON - 34 - 26 * math.sin(x / 210.0) - 18 * math.sin(x / 83.0 + 1.3) - 12 * math.sin(x / 41.0)
        pts.append((x, y))
        x += 24
    pts.append((W, base))
    crete = '<polygon points="%s" fill="url(#crete)"/>' % ' '.join('%.1f,%.1f' % p for p in pts)

    # silhouette de ville, plus dense au centre
    immeubles, fenetres, balises = [], [], []
    x = 340
    while x < W - 340:
        dist = abs(x - CX) / (W / 2)
        ht = rnd.uniform(26, 150) * (1.25 - dist * 0.8)
        w = rnd.uniform(18, 58)
        y0 = base - ht
        immeubles.append('<rect x="%.1f" y="%.1f" width="%.1f" height="%.1f"/>' % (x, y0, w, ht + 4))
        if ht > 100 and rnd.random() < .5:
            immeubles.append('<rect x="%.1f" y="%.1f" width="3" height="%.1f"/>' % (x + w / 2 - 1.5, y0 - 38, 40))
            balises.append('<circle cx="%.1f" cy="%.1f" r="3" fill="%s" opacity=".95"/>' % (x + w / 2, y0 - 40, ROUGE))
        for _ in range(int(ht * w / 520)):
            fx, fy = x + rnd.uniform(3, w - 6), y0 + rnd.uniform(6, ht - 6)
            chaud = rnd.random() < .08
            fenetres.append('<rect x="%.1f" y="%.1f" width="3" height="4" fill="%s" opacity="%.2f"/>' % (
                fx, fy, CHAUD_VIF if chaud else '#a9bde8', .85 if chaud else rnd.uniform(.18, .5)))
        x += w + rnd.uniform(2, 14)
    defs = (
        '<linearGradient id="crete" x1="0" y1="0" x2="0" y2="1"><stop offset="0" stop-color="#2a3d70"/>'
        '<stop offset="1" stop-color="#101b3c"/></linearGradient>'
        '<linearGradient id="ville" x1="0" y1="0" x2="0" y2="1"><stop offset="0" stop-color="#1b2b57"/>'
        '<stop offset="1" stop-color="#0b1330"/></linearGradient>'
        '<linearGradient id="sol" x1="0" y1="0" x2="0" y2="1"><stop offset="0" stop-color="#0d1633"/>'
        '<stop offset="1" stop-color="#080e24"/></linearGradient>'
        '<linearGradient id="brume" x1="0" y1="0" x2="0" y2="1"><stop offset="0" stop-color="%s" stop-opacity="0"/>'
        '<stop offset="1" stop-color="%s" stop-opacity=".34"/></linearGradient>' % (CHAUD_VIF, CHAUD_VIF))
    corps = (
        crete +
        '<g fill="url(#ville)">%s</g>' % ''.join(immeubles) +
        ''.join(fenetres) + ''.join(balises) +
        '<rect x="0" y="%d" width="%d" height="%d" fill="url(#sol)"/>' % (base, W, H - base) +
        '<rect x="0" y="%d" width="%d" height="90" fill="url(#brume)"/>' % (base - 90, W))
    return svg(W, H, corps, defs, 'Horizon : crête et ville lointaine')


# ------------------------------------------------------------------ 20 midground
def pylone(x, haut, base, largeur=64):
    """Pylône d'antenne en treillis, base au sol (y=base), sommet à y=haut."""
    g = []
    g.append('<line x1="%d" y1="%d" x2="%d" y2="%d"/>' % (x - largeur // 2, base, x - 6, haut))
    g.append('<line x1="%d" y1="%d" x2="%d" y2="%d"/>' % (x + largeur // 2, base, x + 6, haut))
    n = 9
    for i in range(n):
        t0, t1 = i / n, (i + 1) / n
        y0, y1 = base + (haut - base) * t0, base + (haut - base) * t1
        w0, w1 = largeur / 2 - (largeur / 2 - 6) * t0, largeur / 2 - (largeur / 2 - 6) * t1
        g.append('<line x1="%.1f" y1="%.1f" x2="%.1f" y2="%.1f"/>' % (x - w0, y0, x + w1, y1))
        g.append('<line x1="%.1f" y1="%.1f" x2="%.1f" y2="%.1f"/>' % (x + w0, y0, x - w1, y1))
        g.append('<line x1="%.1f" y1="%.1f" x2="%.1f" y2="%.1f"/>' % (x - w1, y1, x + w1, y1))
    g.append('<line x1="%d" y1="%d" x2="%d" y2="%d"/>' % (x, haut, x, haut - 70))
    return ('<g stroke="#17224a" stroke-width="3.2" fill="none">%s</g>'
            '<circle cx="%d" cy="%d" r="5" fill="%s"/><circle cx="%d" cy="%d" r="14" fill="%s" opacity=".25"/>'
            % (''.join(g), x, haut - 74, ROUGE, x, haut - 74, ROUGE))


def conteneur(x, y, w, h, teinte):
    ribs = ''.join('<line x1="%.1f" y1="%d" x2="%.1f" y2="%d"/>' % (x + 10 + i * (w - 20) / 9.0, y + 6, x + 10 + i * (w - 20) / 9.0, y + h - 6) for i in range(10))
    return ('<rect x="%d" y="%d" width="%d" height="%d" fill="%s"/>'
            '<g stroke="#0a1230" stroke-opacity=".6" stroke-width="2">%s</g>'
            '<rect x="%d" y="%d" width="%d" height="5" fill="#6b83bb" opacity=".35"/>'
            '<rect x="%d" y="%d" width="%d" height="%d" fill="#04081a" opacity=".25"/>'
            % (x, y, w, h, teinte, ribs, x, y, w, x, y + h - 10, w, 10))


def midground():
    sol_y = 905
    lignes = []
    for xb in range(-900, W + 901, 240):
        lignes.append('<line x1="%d" y1="%d" x2="%d" y2="%d"/>' % (CX, HORIZON + 40, xb, H))
    traverses = ''.join('<line x1="0" y1="%d" x2="%d" y2="%d"/>' % (y, W, y) for y in (940, 985, 1050, 1140, 1250))
    defs = (
        '<linearGradient id="pont" x1="0" y1="0" x2="0" y2="1"><stop offset="0" stop-color="#1c2850"/>'
        '<stop offset="1" stop-color="#090f26"/></linearGradient>'
        '<radialGradient id="lampe" cx=".5" cy=".5" r=".5"><stop offset="0" stop-color="%s" stop-opacity=".9"/>'
        '<stop offset=".3" stop-color="%s" stop-opacity=".35"/><stop offset="1" stop-color="%s" stop-opacity="0"/></radialGradient>'
        '<radialGradient id="flaque" cx=".5" cy=".5" r=".5"><stop offset="0" stop-color="%s" stop-opacity=".28"/>'
        '<stop offset="1" stop-color="%s" stop-opacity="0"/></radialGradient>'
        '<clipPath id="decoupe"><rect x="0" y="%d" width="%d" height="%d"/></clipPath>'
    ) % (CHAUD_VIF, CHAUD_VIF, CHAUD_VIF, CHAUD_VIF, CHAUD_VIF, sol_y, W, H - sol_y)
    lampes = ''
    for lx, ly in ((845, 760), (1459, 760)):
        lampes += ('<rect x="%d" y="%d" width="5" height="%d" fill="#101a3a"/>'
                   '<rect x="%d" y="%d" width="26" height="7" rx="3" fill="#1c2a55"/>'
                   '<circle cx="%d" cy="%d" r="46" fill="url(#lampe)"/>'
                   '<ellipse cx="%d" cy="%d" rx="170" ry="26" fill="url(#flaque)"/>'
                   % (lx, ly, sol_y - ly + 18, lx - 10, ly - 3, lx + 2, ly + 6, lx + 2, sol_y + 30))
    corps = (
        # éléments posés sur la plateforme, derrière le bord de pont
        pylone(250, 360, sol_y + 8) + pylone(2030, 460, sol_y + 8, 58) + pylone(590, 600, sol_y + 4, 40) +
        conteneur(120, 800, 210, 108, '#1d2c55') + conteneur(335, 826, 170, 82, '#26396c') +
        conteneur(1830, 796, 220, 112, '#243664') + conteneur(2062, 830, 160, 78, '#1a2850') +
        lampes +
        # pont
        '<rect x="0" y="%d" width="%d" height="%d" fill="url(#pont)"/>' % (sol_y, W, H - sol_y) +
        '<rect x="0" y="%d" width="%d" height="4" fill="#6d86c4" opacity=".55"/>' % (sol_y, W) +
        '<g clip-path="url(#decoupe)"><g stroke="#3a4f86" stroke-opacity=".32" stroke-width="2">%s</g>'
        '<g stroke="#3a4f86" stroke-opacity=".22" stroke-width="2">%s</g>'
        '<ellipse cx="%d" cy="1075" rx="560" ry="74" fill="none" stroke="#6b83bb" stroke-opacity=".5" stroke-width="5"/>'
        '<ellipse cx="%d" cy="1075" rx="400" ry="52" fill="none" stroke="#6b83bb" stroke-opacity=".28" stroke-width="3" stroke-dasharray="26 18"/>'
        '</g>' % (''.join(lignes), traverses, CX, CX))
    return svg(W, H, corps, defs, 'Plateforme, mâts et conteneurs')


# ------------------------------------------------------------------ 30 drone corps
def rotor(cx, cy, rx, ry, op=1.0):
    return (
        '<g opacity="%.2f">'
        '<ellipse cx="%d" cy="%d" rx="%d" ry="%d" fill="url(#disque)"/>'
        '<ellipse cx="%d" cy="%d" rx="%d" ry="%d" fill="none" stroke="#b7c8ee" stroke-opacity=".28" stroke-width="2"/>'
        '<ellipse cx="%d" cy="%d" rx="%d" ry="%d" fill="none" stroke="#b7c8ee" stroke-opacity=".16" stroke-width="2"/>'
        '<ellipse cx="%d" cy="%d" rx="26" ry="9" fill="#0d1531"/>'
        '<ellipse cx="%d" cy="%d" rx="14" ry="5" fill="#33457a"/>'
        '</g>' % (op, cx, cy, rx, ry, cx, cy, rx, ry, cx, cy, int(rx * .72), int(ry * .72), cx, cy + 14, cx, cy + 12))


def drone_corps():
    vw, vh = 1200, 800
    cx = 600
    defs = (
        '<linearGradient id="coque" x1="0" y1="0" x2="0" y2="1"><stop offset="0" stop-color="#4a5f94"/>'
        '<stop offset=".35" stop-color="#27365f"/><stop offset="1" stop-color="#0e1630"/></linearGradient>'
        '<linearGradient id="bras" x1="0" y1="0" x2="0" y2="1"><stop offset="0" stop-color="#34456f"/>'
        '<stop offset="1" stop-color="#121b38"/></linearGradient>'
        '<linearGradient id="brasfond" x1="0" y1="0" x2="0" y2="1"><stop offset="0" stop-color="#232f55"/>'
        '<stop offset="1" stop-color="#0c1330"/></linearGradient>'
        '<radialGradient id="disque" cx=".5" cy=".5" r=".5"><stop offset="0" stop-color="#9fb4e0" stop-opacity=".05"/>'
        '<stop offset=".8" stop-color="#9fb4e0" stop-opacity=".2"/><stop offset="1" stop-color="#9fb4e0" stop-opacity=".02"/></radialGradient>'
        '<radialGradient id="objectif" cx=".42" cy=".38" r=".7"><stop offset="0" stop-color="#2b5ea8"/>'
        '<stop offset=".45" stop-color="#0f2a58"/><stop offset="1" stop-color="#050b1e"/></radialGradient>'
        '<radialGradient id="boule" cx=".4" cy=".3" r=".8"><stop offset="0" stop-color="#34466f"/>'
        '<stop offset="1" stop-color="#0a1126"/></radialGradient>'
        '<radialGradient id="halo" cx=".5" cy=".5" r=".5"><stop offset="0" stop-color="%s" stop-opacity=".9"/>'
        '<stop offset="1" stop-color="%s" stop-opacity="0"/></radialGradient>'
        '<radialGradient id="haloF" cx=".5" cy=".5" r=".5"><stop offset="0" stop-color="#bcd2ff" stop-opacity=".8"/>'
        '<stop offset="1" stop-color="#bcd2ff" stop-opacity="0"/></radialGradient>'
        '<filter id="flou4"><feGaussianBlur stdDeviation="4"/></filter>' % (ROUGE, ROUGE))
    corps = ''
    # bras arrière (plus petits, plus hauts)
    for sx in (-1, 1):
        mx, my = cx + sx * 300, 330
        corps += ('<path d="M%d,400 L%d,%d L%d,%d L%d,420 Z" fill="url(#brasfond)"/>'
                  % (cx + sx * 80, mx, my - 8, mx, my + 14, cx + sx * 80))
    for sx in (-1, 1):
        corps += rotor(cx + sx * 300, 318, 128, 20, .8)
    # bras avant (plus bas, plus larges)
    for sx in (-1, 1):
        mx, my = cx + sx * 410, 470
        corps += ('<path d="M%d,410 L%d,%d L%d,%d L%d,455 Z" fill="url(#bras)"/>'
                  % (cx + sx * 100, mx, my - 14, mx, my + 18, cx + sx * 100))
        corps += ('<line x1="%d" y1="%d" x2="%d" y2="%d" stroke="#8aa2d8" stroke-opacity=".5" stroke-width="3"/>'
                  % (cx + sx * 100, 412, mx, my - 13))
        corps += '<rect x="%d" y="%d" width="52" height="40" rx="12" fill="#101a38"/>' % (mx - 26, my - 10)
    for sx in (-1, 1):
        corps += rotor(cx + sx * 410, 452, 168, 26)
    # train d'atterrissage
    for sx in (-1, 1):
        corps += ('<path d="M%d,452 C%d,540 %d,600 %d,650" fill="none" stroke="#101a38" stroke-width="13" stroke-linecap="round"/>'
                  '<rect x="%d" y="646" width="86" height="12" rx="6" fill="#0c1430"/>'
                  % (cx + sx * 96, cx + sx * 130, cx + sx * 170, cx + sx * 186, cx + sx * 186 - 43))
    # corps principal
    corps += (
        '<rect x="440" y="344" width="320" height="138" rx="62" fill="url(#coque)"/>'
        '<path d="M470,362 C520,332 680,332 730,362" fill="none" stroke="#9ab1e6" stroke-opacity=".6" stroke-width="3" stroke-linecap="round"/>'
        '<ellipse cx="600" cy="352" rx="112" ry="34" fill="#3b5084" opacity=".85"/>'
        '<rect x="520" y="394" width="160" height="16" rx="8" fill="#0b1228"/>'
        '<circle cx="548" cy="402" r="4" fill="#9db6e6" opacity=".8"/><circle cx="566" cy="402" r="4" fill="#9db6e6" opacity=".4"/>'
        '<circle cx="584" cy="402" r="4" fill="#9db6e6" opacity=".25"/>'
        # reflet chaud sous le corps (lumière d'horizon)
        '<path d="M470,470 C520,492 680,492 730,470" fill="none" stroke="%s" stroke-opacity=".55" stroke-width="4" stroke-linecap="round"/>' % CHAUD_VIF +
        # nacelle caméra
        '<rect x="572" y="474" width="56" height="26" fill="#0e1631"/>'
        '<circle cx="600" cy="540" r="70" fill="url(#boule)"/>'
        '<circle cx="600" cy="540" r="52" fill="#0a1126" stroke="#5f79b5" stroke-width="3"/>'
        '<circle cx="600" cy="540" r="40" fill="url(#objectif)"/>'
        '<ellipse cx="586" cy="526" rx="12" ry="7" fill="#fff" opacity=".35" transform="rotate(-30 586 526)"/>'
        '<circle cx="600" cy="540" r="16" fill="none" stroke="#2f6fc0" stroke-opacity=".6" stroke-width="2"/>'
        '<path d="M545,596 C570,614 630,614 655,596" fill="none" stroke="%s" stroke-opacity=".5" stroke-width="3" stroke-linecap="round"/>' % CHAUD_VIF +
        # feux de navigation : rouge à gauche (accent), blanc froid à droite
        '<circle cx="%d" cy="%d" r="38" fill="url(#halo)"/><circle cx="%d" cy="%d" r="6" fill="#ffd9dc"/>'
        '<circle cx="%d" cy="%d" r="30" fill="url(#haloF)"/><circle cx="%d" cy="%d" r="5" fill="#fff"/>'
        '<circle cx="652" cy="500" r="5" fill="%s"/>' % (cx - 410, 470, cx - 410, 470, cx + 410, 470, cx + 410, 470, ROUGE))
    return svg(vw, vh, corps, defs, 'Drone héros, corps')


# ------------------------------------------------------------------ 31 drone viseur
def viseur():
    vw, vh = 1600, 1000
    c = '#eaf0ff'
    g = []
    # coins
    L = 150
    for (x, y, dx, dy) in ((50, 50, 1, 1), (vw - 50, 50, -1, 1), (50, vh - 50, 1, -1), (vw - 50, vh - 50, -1, -1)):
        g.append('<path d="M%d,%d L%d,%d L%d,%d" fill="none" stroke="%s" stroke-width="7" stroke-linecap="square" stroke-opacity=".95"/>'
                 % (x, y + dy * L, x, y, x + dx * L, y, c))
    # cadre fin
    g.append('<rect x="50" y="50" width="%d" height="%d" fill="none" stroke="%s" stroke-opacity=".22" stroke-width="2"/>' % (vw - 100, vh - 100, c))
    # graduations haut/bas
    for i in range(0, 61):
        x = 250 + i * (vw - 500) / 60.0
        h = 20 if i % 5 == 0 else 10
        g.append('<line x1="%.1f" y1="50" x2="%.1f" y2="%d" stroke="%s" stroke-opacity=".5" stroke-width="2"/>' % (x, x, 50 + h, c))
        g.append('<line x1="%.1f" y1="%d" x2="%.1f" y2="%d" stroke="%s" stroke-opacity=".5" stroke-width="2"/>' % (x, vh - 50, x, vh - 50 - h, c))
    # échelle d'élévation gauche/droite
    for i in range(0, 37):
        y = 220 + i * (vh - 440) / 36.0
        w = 20 if i % 6 == 0 else 10
        g.append('<line x1="50" y1="%.1f" x2="%d" y2="%.1f" stroke="%s" stroke-opacity=".5" stroke-width="2"/>' % (y, 50 + w, y, c))
        g.append('<line x1="%d" y1="%.1f" x2="%d" y2="%.1f" stroke="%s" stroke-opacity=".5" stroke-width="2"/>' % (vw - 50, y, vw - 50 - w, y, c))
    # réticule : repères autour de la zone centrale (la zone x=400..1200, y=280..720 reste vide)
    for (x0, y0, x1, y1) in ((350, 500, 390, 500), (1210, 500, 1250, 500), (800, 230, 800, 270), (800, 730, 800, 770)):
        g.append('<line x1="%d" y1="%d" x2="%d" y2="%d" stroke="%s" stroke-width="3" stroke-opacity=".8"/>' % (x0, y0, x1, y1, c))
    g.append('<path d="M330,330 A470,300 0 0 1 470,235" fill="none" stroke="%s" stroke-opacity=".35" stroke-width="2"/>' % c)
    g.append('<path d="M1270,330 A470,300 0 0 0 1130,235" fill="none" stroke="%s" stroke-opacity=".35" stroke-width="2"/>' % c)
    g.append('<path d="M330,670 A470,300 0 0 0 470,765" fill="none" stroke="%s" stroke-opacity=".35" stroke-width="2"/>' % c)
    g.append('<path d="M1270,670 A470,300 0 0 1 1130,765" fill="none" stroke="%s" stroke-opacity=".35" stroke-width="2"/>' % c)
    # voyant d'enregistrement (accent rouge) et jauges sans texte
    g.append('<circle cx="120" cy="120" r="11" fill="%s"/><circle cx="120" cy="120" r="22" fill="none" stroke="%s" stroke-opacity=".5" stroke-width="2"/>' % (ROUGE, ROUGE))
    g.append('<rect x="160" y="112" width="120" height="6" fill="%s" opacity=".5"/><rect x="160" y="124" width="70" height="6" fill="%s" opacity=".3"/>' % (c, c))
    g.append('<rect x="%d" y="%d" width="140" height="6" fill="%s" opacity=".5"/><rect x="%d" y="%d" width="80" height="6" fill="%s" opacity=".3"/>' % (vw - 300, vh - 130, c, vw - 300, vh - 118, c))
    # ancre documentée
    ancre = '<!-- ANCHOR panneau A : zone centrale libre x=400 y=280 w=800 h=440 (viewBox 1600x1000) -->'
    return svg(vw, vh, ancre + ''.join(g), '', 'Drone héros, cadre de viseur')


# ------------------------------------------------------------------ 40 / 41 battants
def battant(gauche=True):
    vw, vh = 1260, 1296
    # côté « intérieur » (bord qui se rejoint au centre) : à droite pour le battant gauche
    ix = vw - 24
    g = []
    cotes = [] if gauche else []
    seams = [210 * i for i in range(1, 6)]
    for sx in seams:
        g.append('<rect x="%d" y="70" width="5" height="%d" fill="#090f24"/><rect x="%d" y="70" width="2" height="%d" fill="#4a5d8f" opacity=".45"/>' % (sx, vh - 160, sx + 5, vh - 160))
    for sy in (330, 700, 1040):
        g.append('<rect x="0" y="%d" width="%d" height="9" fill="#070c1f"/><rect x="0" y="%d" width="%d" height="2" fill="#566a9e" opacity=".4"/>' % (sy, vw, sy + 9, vw))
    for sx in range(60, vw - 40, 90):
        for sy in (330, 700, 1040):
            g.append('<circle cx="%d" cy="%d" r="5" fill="#0b1330"/><circle cx="%d" cy="%d" r="2" fill="#7e93c8" opacity=".5"/>' % (sx, sy - 18, sx - 1, sy - 19))
    # poutre haute et bas de porte
    g.append('<rect x="0" y="0" width="%d" height="70" fill="#0a1128"/><rect x="0" y="66" width="%d" height="4" fill="#5b70a6" opacity=".5"/>' % (vw, vw))
    bande = ''.join('<polygon points="%d,%d %d,%d %d,%d %d,%d" fill="#3b4d7c" opacity=".8"/>' % (x, vh - 80, x + 36, vh - 80, x + 6, vh, x - 30, vh) for x in range(-30, vw + 60, 72))
    g.append('<rect x="0" y="%d" width="%d" height="80" fill="#0a1128"/>%s' % (vh - 80, vw, bande))
    # liseré lumineux de bord (unique lumière chaude de la porte)
    g.append('<rect x="%d" y="70" width="14" height="%d" fill="url(#lisere)"/>' % (ix, vh - 150))
    g.append('<rect x="%d" y="70" width="14" height="%d" fill="%s" filter="url(#flouL)" opacity=".7"/>' % (ix, vh - 150, CHAUD_VIF))
    defs = (
        '<linearGradient id="tole" x1="0" y1="0" x2="1" y2="0"><stop offset="0" stop-color="#141c38"/>'
        '<stop offset=".6" stop-color="#1f2b4f"/><stop offset="1" stop-color="#2a3a64"/></linearGradient>'
        '<linearGradient id="lisere" x1="0" y1="0" x2="1" y2="0"><stop offset="0" stop-color="#ffb08a"/>'
        '<stop offset="1" stop-color="%s"/></linearGradient>'
        '<filter id="flouL" x="-300%%" y="-2%%" width="700%%" height="104%%"><feGaussianBlur stdDeviation="9"/></filter>' % CHAUD_VIF)
    corps = '<rect width="%d" height="%d" fill="url(#tole)"/>' % (vw, vh) + ''.join(g)
    if not gauche:
        corps = '<g transform="translate(%d,0) scale(-1,1)">%s</g>' % (vw, corps)
    return svg(vw, vh, corps, defs, 'Battant de porte de hangar, ' + ('gauche' if gauche else 'droit'))


# ------------------------------------------------------------------ 50 vignette / 60 grain
def vignette():
    defs = ('<radialGradient id="v" cx=".5" cy=".5" r=".75"><stop offset=".45" stop-color="#03061a" stop-opacity="0"/>'
            '<stop offset="1" stop-color="#03061a" stop-opacity=".78"/></radialGradient>')
    return svg(1920, 1080, '<rect width="1920" height="1080" fill="url(#v)"/>', defs, 'Vignette',
               ' preserveAspectRatio="none"')


def grain():
    defs = ('<filter id="g" x="0" y="0" width="100%" height="100%"><feTurbulence type="fractalNoise" baseFrequency=".85" numOctaves="2" seed="4"/>'
            '<feColorMatrix type="matrix" values="0 0 0 0 1  0 0 0 0 1  0 0 0 0 1  0 0 0 .55 0"/></filter>')
    return svg(256, 256, '<rect width="256" height="256" filter="url(#g)" opacity=".5"/>', defs, 'Grain')


if __name__ == '__main__':
    sortie = sys.argv[1] if len(sys.argv) > 1 else '.'
    os.makedirs(sortie, exist_ok=True)
    print('Calques ->', sortie)
    ecrire(sortie, '00-ciel.svg', ciel())
    ecrire(sortie, '10-horizon.svg', horizon())
    ecrire(sortie, '20-midground.svg', midground())
    ecrire(sortie, '30-drone-corps.svg', drone_corps())
    ecrire(sortie, '31-drone-viseur.svg', viseur())
    ecrire(sortie, '40-battant-gauche.svg', battant(True))
    ecrire(sortie, '41-battant-droit.svg', battant(False))
    ecrire(sortie, '50-vignette.svg', vignette())
    ecrire(sortie, '60-grain.svg', grain())
