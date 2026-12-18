"""Turn Lovable's rendered pages into Arabic RTL copies that use Lovable's own CSS unchanged.

Run:  python -I -X utf8 build.py
Reads home.src.html, shop.src.html, product.src.html (as fetched from the Lovable site)
Writes index.html, shop.html, product.html
"""
import html as H
import re
from pathlib import Path

HERE = Path(__file__).parent
LOVABLE = "https://exact-view-screen-craft.lovable.app"

# Exact English text -> Arabic. Kept close to Lovable's meaning and tone.
T = {
    # head
    "MAVE — Little Things. Beautifully Chosen.": "MAVE — تفاصيل صغيرة. مختارة بعناية.",
    "Shop the Everyday Edit — MAVE": "تسوّقي مختارات كل يوم — MAVE",
    "Seline Structured Handbag — MAVE": "حقيبة سيلين الأنيقة — MAVE",
    # header
    "Design preview · Sample catalogue · No real orders": "توصيل لكل الضفة الغربية · الدفع عند الاستلام",
    "Primary navigation": "القائمة الرئيسية",
    "Shop": "المتجر",
    "New Arrivals": "وصل حديثاً",
    "Best Sellers": "الأكثر مبيعاً",
    "Categories": "الأقسام",
    "Open menu": "فتح القائمة",
    "MAVE — Bags and Beauty, home": "MAVE — الصفحة الرئيسية",
    "MAVE — Bags & Beauty — Radiant Style, Timeless Beauty": "MAVE — حقائب وجمال",
    "Search": "بحث",
    "Account": "حسابي",
    "Wishlist with 0 items": "المفضّلة (0)",
    "Shopping bag with 0 items": "السلة (0)",
    # hero
    "MAVE — The everyday edit": "MAVE — مختارات كل يوم",
    "Little Things.": "تفاصيل صغيرة.",
    "Beautifully Chosen.": "مختارة بعناية.",
    "Discover fashion, beauty and everyday essentials that make every day feel special.": "اكتشفي الأزياء والجمال وأساسيات كل يوم التي تجعل كل يوم مميزاً.",
    "Explore the collection": "اكتشفي المجموعة",
    "New arrivals": "وصل حديثاً",
    "Curated for your everyday": "منتقاة ليومك",
    "An editorial arrangement of a mocha handbag, ivory cup, neutral beauty pieces and gold accessories": "حقيبة بلون الموكا وكوب عاجي وقطع تجميل وإكسسوارات ذهبية",
    "Fashion · Beauty · Living": "أزياء · جمال · أسلوب حياة",
    "Scroll to categories": "انتقلي إلى الأقسام",
    # categories
    "Shop by category": "تسوّقي حسب القسم",
    "Find your kind of beautiful": "اكتشفي جمالك على طريقتك",
    "An edit for every part of your day.": "مختارات لكل لحظة من يومك.",
    "Bags": "حقائب",
    "Beauty & Makeup": "مكياج وجمال",
    "Accessories": "إكسسوارات",
    "Shawls & Scarves": "شالات وأوشحة",
    "Cups & Drinkware": "أكواب",
    "Lifestyle & Gifts": "هدايا ولايف ستايل",
    # new arrivals
    "Just arrived": "وصل حديثاً",
    "New, and worth noticing": "جديد يستحق الانتباه",
    "Fresh little details for your wardrobe, your beauty ritual and your home.": "تفاصيل صغيرة جديدة لخزانتك، ولروتين جمالك، ولبيتك.",
    "View all": "عرض الكل",
    "View all new arrivals": "عرض كل الجديد",
    "Sample": "عيّنة",
    "sample": "عيّنة",
    "Quick add": "إضافة سريعة",
    # gifting
    "A warm interior styled with a handbag, ceramic cup and ribboned gift": "ركن دافئ فيه حقيبة وكوب سيراميك وهدية بشريطة",
    "The gifting journal · Vol. 01": "دفتر الهدايا · العدد 01",
    "The art of a little thought": "فنّ اللفتة الصغيرة",
    "For them.": "لهم.",
    "Or simply for you.": "أو ببساطة، لكِ.",
    "Beautifully considered gifts for life’s small occasions — and for the days that deserve a little something of their own.": "هدايا مختارة بعناية لمناسبات الحياة الصغيرة — وللأيام التي تستحق شيئاً خاصاً بها.",
    "Discover gifting": "اكتشفي الهدايا",
    # best sellers
    "Most loved": "الأكثر حبّاً",
    "The everyday favourites": "مفضّلات كل يوم",
    "A separate edit of sample best sellers, chosen for their timeless appeal.": "مختارات من الأكثر مبيعاً، بجمال لا يبهت مع الوقت.",
    # experience
    "The MAVE experience": "تجربة MAVE",
    "“The beautiful things are often the little ones —": "«أجمل الأشياء غالباً أصغرها —",
    "chosen with care, loved every day.": "نختارها بعناية، ونحبّها كل يوم.»",
    "Considered selection": "اختيار مدروس",
    "A cohesive edit across fashion, beauty and everyday living.": "مجموعة متناسقة من الأزياء والجمال وأساسيات الحياة اليومية.",
    "A personal touch": "لمسة شخصية",
    "Pieces that feel easy to make your own, and lovely to share.": "قطع يسهل أن تصبح لكِ، ويجمل أن تُهدى.",
    "Beautifully presented": "تقديم أنيق",
    "An unboxing experience imagined with the same care as the edit.": "تغليف نهتمّ به بنفس عناية الاختيار.",
    # inspiration
    "In the everyday": "في كل يوم",
    "A little inspiration, daily": "إلهام صغير، كل يوم",
    "MAVE — Bags & Beauty": "MAVE — حقائب وجمال",
    # footer
    "Little things, beautifully chosen.": "تفاصيل صغيرة، مختارة بعناية.",
    "A considered edit of fashion, beauty and everyday pieces, brought together with a sense of ease.": "مختارات مدروسة من الأزياء والجمال وقطع كل يوم، تجتمع ببساطة وأناقة.",
    "Shop the edit": "تسوّقي",
    "Customer care": "خدمة العملاء",
    "Help & FAQs": "أسئلة شائعة",
    "Shipping & returns": "التوصيل والإرجاع",
    "My account": "حسابي",
    "Privacy policy": "سياسة الخصوصية",
    "Stay in touch": "تواصلي معنا",
    "Customer-care contact details to be confirmed.": "واتساب وإيميل خدمة العملاء: [بانتظار التأكيد]",
    "Instagram · Facebook · TikTok": "إنستغرام · فيسبوك · تيك توك",
    "Social links to be confirmed.": "الروابط: [بانتظار التأكيد]",
    "Customer support": "خدمة العملاء",
    "© 2026 MAVE — Bags & Beauty": "© 2026 MAVE — حقائب وجمال",
    "Design preview · Sample products · No real purchases": "الدفع عند الاستلام · توصيل لكل الضفة",
    # shop page
    "The MAVE collection": "مجموعة MAVE",
    "Beautiful things, all in one place.": "كل الأشياء الجميلة، في مكان واحد.",
    "Explore the sample boutique edit. Every piece and price is for design preview only, not confirmed inventory.": "تصفّحي مختاراتنا. القطع والأسعار هنا عيّنات للتصميم فقط.",
    "Search the sample catalogue": "ابحثي في المتجر",
    "Search the collection": "ابحثي في المجموعة",
    "Sort by": "ترتيب حسب",
    "Featured": "المميّز",
    "Newest": "الأحدث",
    "Popularity": "الأكثر شعبية",
    "Price: low to high": "السعر: من الأقل للأعلى",
    "Price: high to low": "السعر: من الأعلى للأقل",
    "All": "الكل",
    "pieces": "قطعة",
    "Looking for something particular?": "تبحثين عن شيء معيّن؟",
    "Discover the art of a thoughtful gift.": "اكتشفي فنّ الهدية المدروسة.",
    "Explore gifts": "اكتشفي الهدايا",
    # product page
    "Show product view": "صورة المنتج",
    "Show styled view": "صورة بتنسيق",
    "Sample piece · Design preview": "قطعة عيّنة · للتصميم",
    "A polished silhouette with a soft leather-look finish, considered compartments and subtle gold-tone hardware. Designed as an elegant everyday companion.": "تصميم أنيق بلمسة جلدية ناعمة، وجيوب مدروسة، وإكسسوارات ذهبية هادئة. رفيقة أنيقة لكل يوم.",
    "Colour": "اللون",
    "Mocha": "موكا",
    "Soft Taupe": "رمادي دافئ",
    "Decrease quantity": "إنقاص الكمية",
    "Quantity 1": "الكمية 1",
    "Increase quantity": "زيادة الكمية",
    "Add to preview bag": "أضيفي إلى السلة",
    "Add to wishlist": "أضيفي إلى المفضّلة",
    "This is sample catalogue content. Adding an item demonstrates the bag only; checkout and real purchasing are disabled.": "الدفع نقداً عند الاستلام. التوصيل للضفة الغربية 20 ₪.",
    "The details": "التفاصيل",
    "Product materials, dimensions and care information will be confirmed with the real inventory before launch.": "الخامة والمقاسات وطريقة العناية: [بانتظار بيانات المنتج]",
    "Delivery rates, timings and return terms are not offered in this preview. See the shipping page for the launch checklist.": "التوصيل: الضفة 20 ₪، القدس 30 ₪، الداخل 70 ₪. الاستبدال حسب سياسة الإرجاع.",
    "You may also like": "قد يعجبك أيضاً",
    "Complete the little edit": "أكملي إطلالتك",
    "Notifications alt+T": "الإشعارات",
}

# Product names (and their "View …" / "Save … to wishlist" labels)
NAMES = {
    "Seline Structured Handbag": "حقيبة سيلين الأنيقة",
    "Aurelia Satin Scarf": "وشاح أوريليا الساتان",
    "Luna Beauty Edit": "مجموعة لونا للجمال",
    "Élan Gold-Tone Hoops": "حلق إيلان الذهبي",
    "Noor Mini Shoulder Bag": "حقيبة نور الصغيرة",
    "The Little Gift Set": "صندوق الهدية الصغير",
    "Velour Lip Duo": "ثنائي فيلور للشفاه",
    "Mara Ceramic Cup": "كوب مارا السيراميك",
    "Copymaster Signature Box": "صندوق Copymaster المميّز",
    "Copy One Everyday Set": "مجموعة Copy One اليومية",
    "Solace Woven Shawl": "شال سولاس المنسوج",
    "Pearl Detail Clips": "مشابك اللؤلؤ",
}
for en, ar in NAMES.items():
    T[en] = ar
    T[f"View {en}"] = f"عرض {ar}"
    T[f"Save {en} to wishlist"] = f"أضيفي {ar} للمفضّلة"
for cat in ["Bags", "Beauty & Makeup", "Accessories", "Shawls & Scarves", "Copymaster", "Copy One", "Cups & Drinkware", "Lifestyle & Gifts"]:
    T[f"{cat} collection"] = f"قسم {T.get(cat, cat)}"
for i in range(1, 6):
    T[f"MAVE editorial inspiration {i}"] = f"إلهام من MAVE {i}"

PAGES = {"home.src.html": "index.html", "shop.src.html": "shop.html", "product.src.html": "product.html"}

EXTRA_MOTES = "".join(
    f'<span class="hero-particle" style="left:{x}%;top:{y}%;animation-delay:-{d * 2}s"></span>'
    for x, y, d in [(4, 40, 3), (12, 12, 14), (27, 52, 6), (33, 86, 19), (44, 34, 9), (56, 48, 22),
                    (68, 26, 12), (79, 58, 5), (84, 9, 17), (91, 82, 26), (23, 30, 11), (71, 90, 8)]
)

# Page-wide light motes (homepage only): fixed layer, never blocks clicks
_rng = __import__("random").Random(7)
MOTE_FIELD = '<div class="mote-field" aria-hidden="true">' + "".join(
    f'<span class="mote" style="left:{_rng.uniform(2, 98):.1f}%;top:{_rng.uniform(4, 98):.1f}%;'
    f'animation-delay:-{_rng.uniform(0, 50):.1f}s,-{_rng.uniform(0, 7):.1f}s;animation-duration:{_rng.uniform(34, 56):.0f}s,{_rng.uniform(4.5, 8):.1f}s"></span>'
    for _ in range(46)
) + "</div>"

FONTS = ('<link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,400;0,500;0,600;1,400;1,500'
         '&family=Manrope:wght@400;500;600&family=Amiri:wght@400;700&family=Readex+Pro:wght@300;400;500;600'
         '&family=Noto+Naskh+Arabic:wght@400;500;600&family=IBM+Plex+Sans+Arabic:wght@300;400;500;600'
         '&family=El+Messiri:wght@400;500;600&family=Tajawal:wght@300;400;500&display=swap">')

TAIL = """
<div class="font-switch" role="group" aria-label="مقارنة الخطوط (للمراجعة فقط)">الخط:
  <button data-f="1" aria-pressed="true">1</button><button data-f="2" aria-pressed="false">2</button><button data-f="3" aria-pressed="false">3</button>
</div>
<script>
// Reveal on scroll, like Lovable
const io = new IntersectionObserver(es => es.forEach(e => { if (e.isIntersecting) { e.target.classList.add('is-visible'); io.unobserve(e.target); } }), { threshold: 0.08 });
document.querySelectorAll('.reveal-section').forEach(el => io.observe(el));
// Font comparison (review only)
const sw = document.querySelectorAll('.font-switch button');
const pick = f => { document.documentElement.dataset.font = f; sw.forEach(b => b.setAttribute('aria-pressed', b.dataset.f === f)); try { localStorage.mave_font = f; } catch (e) {} };
sw.forEach(b => b.onclick = () => pick(b.dataset.f));
try { if (localStorage.mave_font) pick(localStorage.mave_font); } catch (e) {}
</script>
"""


def tr_text(m):
    lead, core, trail = re.match(r"(\s*)(.*?)(\s*)$", m.group(1), re.S).groups()
    key = H.unescape(core)
    return ">" + lead + (H.escape(T[key], quote=False) if key in T else core) + trail + "<"


def tr_attr(m):
    key = H.unescape(m.group(2))
    return f'{m.group(1)}="{H.escape(T[key]) if key in T else m.group(2)}"'


def link(m):
    href = m.group(1)
    if href == "/" or href.startswith("/?"):
        return 'href="index.html"'
    if href.startswith("/shop"):
        return 'href="shop.html"'
    if href.startswith("/product/"):
        return 'href="product.html"'
    if href.startswith("#"):
        return f'href="{href}"'
    return 'href="#"'



# ---- Copy One / Copymaster are not categories (decided 2026-12-18): a product's description says if it is a copy
def drop_el(h, start_pat, tag):
    """Remove every element whose opening tag matches start_pat, including its nested children."""
    while True:
        m = re.search(start_pat, h)
        if not m:
            return h
        depth, pos = 0, m.start()
        for t in re.finditer(rf"<{tag}\b|</{tag}>", h[pos:]):
            depth += -1 if t.group(0).startswith("</") else 1
            if depth == 0:
                h = h[:pos] + h[pos + t.end():]
                break
        else:
            return h

def drop_copy_categories(h):
    h = drop_el(h, r'<a class="group block" href="/shop\?category=Copy(?:master|\+One)"', "a")   # homepage category cards
    h = drop_el(h, r'<li><a [^>]*href="/shop\?category=Copy(?:master|\+One)"', "li")              # footer links
    h = re.sub(r'<button aria-pressed="false"[^>]*>Copy(?:master| One)</button>', "", h)           # shop filter chips
    for slug in ("copymaster-signature-box", "copy-one-everyday-set"):                              # their sample products
        i = h.find(f'href="/product/{slug}"')
        if i != -1:
            start, depth = h.rfind("<article", 0, i), 0
            for t in re.finditer(r"<article\b|</article>", h[start:]):
                depth += -1 if t.group(0).startswith("</") else 1
                if depth == 0:
                    h = h[:start] + h[start + t.end():]
                    break
    h = h.replace('<p>12<!-- --> sample <!-- -->pieces</p>', '<p>10<!-- --> sample <!-- -->pieces</p>')
    # 6 categories: 3 per row on desktop instead of 4
    h = h.replace('<div class="grid grid-cols-2 gap-x-3 gap-y-8 md:grid-cols-4 md:gap-x-5 md:gap-y-10">',
                  '<div class="grid grid-cols-2 gap-x-3 gap-y-8 md:grid-cols-3 md:gap-x-5 md:gap-y-10">', 1)
    return h

for src, out in PAGES.items():
    h = (HERE / src).read_text(encoding="utf-8")
    h = drop_copy_categories(h)
    h = re.sub(r"<script\b.*?</script>", "", h, flags=re.S)
    h = re.sub(r'<link[^>]*rel="(modulepreload|preload)"[^>]*>', "", h)
    h = re.sub(r'<aside[^>]*Edit with Lovable.*?</aside>', "", h, flags=re.S)
    h = re.sub(r'<style[^>]*>[^<]*lovable-badge.*?</style>', "", h, flags=re.S)
    h = re.sub(r'<[a-z]+[^>]*id="lovable-badge".*?</aside>', "", h, flags=re.S)
    h = h.replace('<html lang="en"', '<html lang="ar" dir="rtl"', 1)
    h = re.sub(r'<link[^>]*fonts\.googleapis\.com/css2[^>]*>', FONTS, h)
    h = re.sub(r'href="/assets/styles-[^"]+\.css"', 'href="styles.css"', h)
    h = h.replace("</head>", '<link rel="stylesheet" href="rtl.css"></head>', 1)
    h = h.replace('src="/__l5e/', f'src="{LOVABLE}/__l5e/').replace('href="/favicon', f'href="{LOVABLE}/favicon')
    h = re.sub(r'href="(/[^"]*|#[^"]*)"', link, h)
    h = re.sub(r"(alt|aria-label|placeholder|title|content)=\"([^\"]*)\"", tr_attr, h)
    h = re.sub(r">([^<>]+)<", tr_text, h)
    h = re.sub(r"<title>(.*?)</title>", lambda m: f"<title>{T.get(m.group(1), m.group(1))}</title>", h)
    # more, finer motes inside the hero's particle layer
    # Removed by request: the "A little inspiration, daily" gallery section
    h = re.sub(r'<section(?:(?!<section).)*?(?:A little inspiration, daily|إلهام صغير، كل يوم).*?</section>', '', h, count=1, flags=re.S)
    h = h.replace('<span class="hero-particle"', EXTRA_MOTES + '<span class="hero-particle"', 1)
    if out == "index.html":
        h = h.replace("</body>", MOTE_FIELD + "</body>", 1)
    h = h.replace("</body>", TAIL + "</body>", 1)
    (HERE / out).write_text(h, encoding="utf-8")
    body = re.sub(r"<(script|style)\b.*?</\1>", "", h, flags=re.S)
    left = sorted({s.strip() for s in re.findall(r">([^<>]*[A-Za-z]{3}[^<>]*)<", body) if s.strip()})
    print(out, "| English still showing:", [s for s in left if not re.search("[\u0600-\u06FF]", s) and s not in ("Copymaster", "Copy One", "MAVE")][:15])
