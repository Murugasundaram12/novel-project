// --- BULLETPROOF SVG ICON RENDER ENGINE (Offline & Online 100% Reliable) ---
const SVG_ICONS_MAP = {
  'book-open': '<svg class="lucide lucide-book-open" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M2 3h6a4 4 0 0 1 4 4v14a3 3 0 0 0-3-3H2z"/><path d="M22 3h-6a4 4 0 0 0-4 4v14a3 3 0 0 1 3-3h7z"/></svg>',
  'feather': '<svg class="lucide lucide-feather" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M20.24 12.24a6 6 0 0 0-8.49-8.49L3 13v5h5l9.75-9.76z"/><line x1="16" y1="8" x2="2" y2="22"/><line x1="17.5" y1="15" x2="9" y2="15"/></svg>',
  'home': '<svg class="lucide lucide-home" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="m3 9 9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/><polyline points="9 22 9 12 15 12 15 22"/></svg>',
  'chevron-down': '<svg class="lucide lucide-chevron-down" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 12 15 18 9"/></svg>',
  'chevron-left': '<svg class="lucide lucide-chevron-left" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="15 18 9 12 15 6"/></svg>',
  'chevron-right': '<svg class="lucide lucide-chevron-right" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="9 18 15 12 9 6"/></svg>',
  'trending-up': '<svg class="lucide lucide-trending-up" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="23 6 13.5 15.5 8.5 10.5 1 18"/><polyline points="17 6 23 6 23 12"/></svg>',
  'award': '<svg class="lucide lucide-award" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="8" r="7"/><polyline points="8.21 13.89 7 23 12 20 17 23 15.79 13.88"/></svg>',
  'users': '<svg class="lucide lucide-users" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M22 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg>',
  'flame': '<svg class="lucide lucide-flame" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M8.5 14.5A2.5 2.5 0 0 0 11 12c0-1.38-.5-2-1-3-1.072-2.143-.224-4.054 2-6 .5 2.5 2 4.9 4 6.5 2 1.6 3 3.5 3 5.5a7 7 0 1 1-14 0c0-1.153.433-2.294 1-3a2.5 2.5 0 0 0 2.5 3.5z"/></svg>',
  'trophy': '<svg class="lucide lucide-trophy" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M6 9H4.5a2.5 2.5 0 0 1 0-5H6"/><path d="M18 9h1.5a2.5 2.5 0 0 0 0-5H18"/><path d="M4 22h16"/><path d="M10 14.66V17c0 .55-.47.98-.97 1.21C7.85 18.75 7 20.24 7 22"/><path d="M14 14.66V17c0 .55.47.98.97 1.21C16.15 18.75 17 20.24 17 22"/><path d="M18 2H6v7a6 6 0 0 0 12 0V2z"/></svg>',
  'layers': '<svg class="lucide lucide-layers" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polygon points="12 2 2 7 12 12 22 7 12 2"/><polyline points="2 17 12 22 22 17"/><polyline points="2 12 12 17 22 12"/></svg>',
  'headphones': '<svg class="lucide lucide-headphones" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M3 14h3a2 2 0 0 1 2 2v3a2 2 0 0 1-2 2H3a1 1 0 0 1-1-1v-5a9 9 0 0 1 18 0v5a1 1 0 0 1-1 1h-3a2 2 0 0 1-2-2v-3a2 2 0 0 1 2-2h3"/></svg>',
  'heart': '<svg class="lucide lucide-heart" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M19 14c1.49-1.46 3-3.21 3-5.5A5.5 5.5 0 0 0 16.5 3c-1.76 0-3 .5-4.5 2-1.5-1.5-2.74-2-4.5-2A5.5 5.5 0 0 0 2 8.5c0 2.3 1.5 4.05 3 5.5l7 7Z"/></svg>',
  'shield': '<svg class="lucide lucide-shield" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/></svg>',
  'zap': '<svg class="lucide lucide-zap" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polygon points="13 2 3 14 12 14 11 22 21 10 12 10 13 2"/></svg>',
  'search': '<svg class="lucide lucide-search" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>',
  'log-in': '<svg class="lucide lucide-log-in" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M15 3h4a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2h-4"/><polyline points="10 17 15 12 10 7"/><line x1="15" y1="12" x2="3" y2="12"/></svg>',
  'user-plus': '<svg class="lucide lucide-user-plus" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M16 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="8.5" cy="7" r="4"/><line x1="20" y1="8" x2="20" y2="14"/><line x1="23" y1="11" x2="17" y2="11"/></svg>',
  'menu': '<svg class="lucide lucide-menu" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="4" x2="20" y1="12" y2="12"/><line x1="4" x2="20" y1="6" y2="6"/><line x1="4" x2="20" y1="18" y2="18"/></svg>',
  'x': '<svg class="lucide lucide-x" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>',
  'sparkles': '<svg class="lucide lucide-sparkles" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="m12 3-1.912 5.813a2 2 0 0 1-1.275 1.275L3 12l5.813 1.912a2 2 0 0 1 1.275 1.275L12 21l1.912-5.813a2 2 0 0 1 1.275-1.275L21 12l-5.813-1.912a2 2 0 0 1-1.275-1.275L12 3Z"/></svg>',
  'play-circle': '<svg class="lucide lucide-play-circle" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><polygon points="10 8 16 12 10 16 10 8"/></svg>',
  'pen-tool': '<svg class="lucide lucide-pen-tool" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="m12 19 7-7 3 3-7 7-3-3z"/><path d="m18 13-1.5-7.5L2 2l3.5 14.5L13 18l5-5z"/><path d="m2 2 7.586 7.586"/><circle cx="11" cy="11" r="2"/></svg>',
  'grid': '<svg class="lucide lucide-grid" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="3" width="7" height="7"/><rect x="14" y="3" width="7" height="7"/><rect x="14" y="14" width="7" height="7"/><rect x="3" y="14" width="7" height="7"/></svg>',
  'arrow-right': '<svg class="lucide lucide-arrow-right" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="5" y1="12" x2="19" y2="12"/><polyline points="12 5 19 12 12 19"/></svg>',
  'clock': '<svg class="lucide lucide-clock" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>',
  'calendar': '<svg class="lucide lucide-calendar" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="4" width="18" height="18" rx="2" ry="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/></svg>',
  'star': '<svg class="lucide lucide-star" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"/></svg>',
  'eye': '<svg class="lucide lucide-eye" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/></svg>',
  'play': '<svg class="lucide lucide-play" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polygon points="5 3 19 12 5 21 5 3"/></svg>',
  'pause': '<svg class="lucide lucide-pause" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="6" y="4" width="4" height="16"/><rect x="14" y="4" width="4" height="16"/></svg>',
  'palette': '<svg class="lucide lucide-palette" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="13.5" cy="6.5" r=".5" fill="currentColor"/><circle cx="17.5" cy="10.5" r=".5" fill="currentColor"/><circle cx="8.5" cy="7.5" r=".5" fill="currentColor"/><circle cx="6.5" cy="12.5" r=".5" fill="currentColor"/><path d="M12 2C6.5 2 2 6.5 2 12s4.5 10 10 10c.92 0 1.7-.71 1.7-1.63 0-.44-.18-.85-.47-1.16-.3-.32-.47-.74-.47-1.21 0-.92.74-1.66 1.66-1.66h2.25c3.04 0 5.5-2.46 5.5-5.5 0-5.5-4.5-9.66-10.17-8.84Z"/></svg>',
  'message-square': '<svg class="lucide lucide-message-square" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"/></svg>',
  'send': '<svg class="lucide lucide-send" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="m22 2-7 20-4-9-9-4Z"/><path d="M22 2 11 13"/></svg>',
  'book': '<svg class="lucide lucide-book" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M4 19.5v-15A2.5 2.5 0 0 1 6.5 2H20v20H6.5a2.5 2.5 0 0 1 0-5H20"/></svg>',
  'globe': '<svg class="lucide lucide-globe" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><line x1="2" x2="22" y1="12" y2="12"/><path d="M12 2a15.3 15.3 0 0 1 4 10 15.3 15.3 0 0 1-4 10 15.3 15.3 0 0 1-4-10 15.3 15.3 0 0 1 4-10z"/></svg>',
  'arrow-up': '<svg class="lucide lucide-arrow-up" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="m18 15-6-6-6 6"/></svg>'
};

function renderAllIcons() {
  const iconElements = document.querySelectorAll('[data-lucide]');
  iconElements.forEach(el => {
    if (el.tagName && el.tagName.toLowerCase() === 'svg') return;
    const name = el.getAttribute('data-lucide');
    if (SVG_ICONS_MAP[name]) {
      const tempWrapper = document.createElement('div');
      tempWrapper.innerHTML = SVG_ICONS_MAP[name];
      const svgEl = tempWrapper.firstChild;
      
      svgEl.setAttribute('data-lucide', name);
      if (el.getAttribute('style')) {
        svgEl.setAttribute('style', el.getAttribute('style'));
      }
      if (el.getAttribute('class')) {
        const classes = el.getAttribute('class').split(' ').filter(c => c.trim().length > 0);
        if (classes.length) svgEl.classList.add(...classes);
      }
      if (el.parentNode) {
        el.parentNode.replaceChild(svgEl, el);
      }
    }
  });

  if (typeof lucide !== 'undefined' && lucide.createIcons) {
    try { lucide.createIcons(); } catch(e) {}
  }
}

// Initial immediate trigger for icons
if (document.readyState === 'loading') {
  document.addEventListener('DOMContentLoaded', renderAllIcons);
} else {
  renderAllIcons();
}

// --- 1. TAMIL NOVEL DATABASE ---
const NOVELS_DATA = [
  {
    id: "ponniyin-selvan",
    titleTa: "பொன்னியின் செல்வன் (3D பதிப்பு)",
    titleEn: "Ponniyin Selvan (3D Edition)",
    author: "அமரர் கல்கி (Kalki)",
    genre: "வரலாறு",
    category: "historical",
    rating: "4.9",
    reads: "142.5K",
    claps: 8420,
    coverImg: "assets/covers/ponniyin_selvan.svg",
    audioAvailable: true,
    audioDuration: "24m 15s",
    tag: "Epic Masterpiece",
    summary: "சோழ சாம்ராஜ்யத்தின் பொற்கால வரலாற்றையும், அருள்மொழிவர்மனின் வீரத்தையும் விவரிக்கும் காவிய நாவல்.",
    chapters: [
      {
        number: 1,
        title: "அத்தியாயம் 1: ஆடித்திருநாள்",
        content: `ஆடிப் பெருக்கு நாளன்று சோழ நாட்டின் தலைநகராகிய பழையாறையிலிருந்து வந்தியத்தேவன் என்ற வாலிபன் குதிரை மீது ஏறிப் புறப்பட்டான். அவனுடைய கையில் வட ஆர்க்காட்டுச் சிற்றரசனாகிய வாணர்குலத் தலைவனின் முத்திரை மோதிரம் ஜொலித்தது.

வானம் மேகமூட்டமாக இருந்தது. காவிரி நதியின் கரைகளில் இருமருங்கும் பசும் பயிர்கள் செழித்து வளர்ந்திருந்தன. வந்தியத்தேவனின் உள்ளத்தில் அலாதியானதொரு மகிழ்ச்சி கொப்பளித்துக் கொண்டிருந்தது. அவன் சோழ நாட்டின் முக்கியமான செய்தி ஒன்றை இளவரசர் அருள்மொழிவர்மனுக்குச் சேர்க்க வேண்டிய கடமையில் பயணித்துக் கொண்டிருந்தான்.

"வீர வாள் ஏந்திய சோழர் மரபு என்றுமே வீழ்வதில்லை!" என்று மனதிற்குள் முணுமுணுத்தவாறே குதிரையை வேகமாகச் செலுத்தினான். வழியில் கடம்பூர் சம்புவரையர் மாளிகையில் நடக்கும் இரகசியக் கூட்டத்தைப் பற்றிய வதந்திகள் அவனைக் எட்டின. அந்த இரகசியத்தின் பின்னணியை அறிவது சோழ நாட்டின் எதிர்காலத்திற்கு மிகவும் அவசியமானது என்று அவன் உணர்ந்தான்.`
      },
      {
        number: 2,
        title: "அத்தியாயம் 2: வந்தியத்தேவன்",
        content: `வந்தியத்தேவன் வீரன் மட்டுமல்ல, அதிபுத்திசாலியும் கூட. கடம்பூர் மாளிகையின் நுழைவாயிலில் நின்ற காவல் வீரர்களைத் தன் சொல்லாற்றலால் மயக்கி உள்ளே நுழைந்தான். 

அங்கே பெரிய பழுவேட்டரையரின் பல்லக்கு வந்திறங்கியது. அறுபத்து நான்கு போர்க்காயங்களை உடம்பில் சுமந்த வீரப் பெரியவர், தன் இளம் மனைவி நந்தினியுடன் வந்திருந்தார். நந்தினியின் முகத்திரைக்குப் பின்னால் இருந்த கண்கள் வீசிய மர்மமான பார்வை வந்தியத்தேவனின் நெஞ்சில் ஒரு புதிய சந்தேக விதையை விதைத்தது.`
      }
    ]
  },
  {
    id: "en-mogath-theeye",
    titleTa: "என் மோகத் தீயே.. என் தாபத் திமிரே..",
    titleEn: "En Mogath Theeye",
    author: "நிலா கிருஷி (Nila Krishi)",
    genre: "காதல்",
    category: "romance",
    rating: "4.8",
    reads: "98.2K",
    claps: 5120,
    coverImg: "assets/covers/en_mogath_theeye.svg",
    audioAvailable: true,
    audioDuration: "18m 40s",
    tag: "Trending #1",
    summary: "முரண்பாடுகளும் அடங்காத காதலும் மோதிக்கொள்ளும் நவீன காதல் காவியம்.",
    chapters: [
      {
        number: 1,
        title: "அத்தியாயம் 1: மழையும் அவளும்",
        content: `அன்று மாலை பெய்த பெருமழை சென்னை நகரத்தையே முடக்கியிருந்தது. கண்ணாடி ஜன்னலின் வழியே வெளியே தெரிந்த மின்சார விளக்குகளின் ஒளியில் மழைத்துளிகள் வைரங்களைப் போல் ஜொலித்தன.

ஆத்விக் தன் கையில் இருந்த காபி கோப்பையைச் சுவைத்தபடி அவளது நினைவுகளில் மூழ்கியிருந்தான். "அவள் வெறும் பெண்ணல்ல... என் அமைதியை அழித்துவிட்டுச் சென்ற புயல்!" என்று அவன் உதடுகள் முணுமுணுத்தன.

அதே நேரத்தில், நகரத்தின் மறுமுனையில் அமைந்திருந்த ஒரு சிறிய அறையில் ருத்ரா தன் டைரியை எழுதிக் கொண்டிருந்தாள். "காதல் என்பது அழகானது என்பார்கள்... ஆனால் உன் காதல் என்னை தினமும் எரிக்கின்ற தீயாக அல்லவா இருக்கிறது!"`
      }
    ]
  },
  {
    id: "vanjathin-madiyil",
    titleTa: "வஞ்சத்தின் மடியில் மலர்ந்த காதல்",
    titleEn: "Vanjathin Madiyil Malartha Kaadhal",
    author: "வியா ஸ்ரீ (Viya Sri)",
    genre: "திகில் & துப்பறியும்",
    category: "thriller",
    rating: "4.7",
    reads: "76.4K",
    claps: 3940,
    coverImg: "assets/covers/vanjathin_madiyil.svg",
    audioAvailable: true,
    audioDuration: "15m 10s",
    tag: "Dark Romance",
    summary: "பழிவாங்க வந்தவள்... பழிவாங்கும் எதிரியின் தம்பியைக் காதலிக்கும் விறுவிறுப்பான க்ரைம் த்ரில்லர்.",
    chapters: [
      {
        number: 1,
        title: "அத்தியாயம் 1: நள்ளிரவுச் சந்திப்பு",
        content: `இரவு 12 மணி. அந்தப் பழைய பங்களாவின் மேல் தளத்தில் மின்விளக்குகள் விட்டு விட்டு எரிந்தன. விக்ரம் தன் கையில் இருந்த இரகசியக் கோப்புகளை ஆராய்ந்து கொண்டிருந்தான்.

அவன் எதிர்பாராத நேரத்தில், கதவு மெதுவாகத் திறந்தது. இருளுக்குள் இருந்து கையில் சிறு துப்பாக்கியுடன் மித்ரா வெளிப்பட்டாள். அவளுடைய கண்கள் கோபத்திலும் பழிவாங்கும் வெறியிலும் சிவந்திருந்தன.

"உன் அண்ணன் செய்த துரோகத்திற்கு நீதான் பதில் சொல்ல வேண்டும் விக்ரம்!" என்றாள் உறுதியான குரலில். ஆனால் விக்ரமின் முகத்தில் எந்தப் பயமும் இல்லை. அவன் மெதுவாக எழுந்து அவளை நோக்கிச் சென்றான்...`
      }
    ]
  },
  {
    id: "mazhaimugil-theendiya",
    titleTa: "மழைமுகில் தீண்டிய மலைமலர்",
    titleEn: "Mazhaimugil Theendiya Malaimalar",
    author: "கவிதா சுப்ரமணியம்",
    genre: "குடும்பத் தொடர்",
    category: "romance",
    rating: "4.6",
    reads: "64.1K",
    claps: 2890,
    coverImg: "assets/covers/mazhaimugil.svg",
    audioAvailable: false,
    audioDuration: "",
    tag: "Popular",
    summary: "மலைக்கிராமப் பெண்ணுக்கும் பிரபல நடிகருக்கும் எதிர்பாராத திருமணத்திற்குப் பின் மலரும் காதல்.",
    chapters: [
      {
        number: 1,
        title: "அத்தியாயம் 1: கொடைக்கானல் காலை",
        content: `கொடைக்கானலின் பனிமூட்டமான காலையில் தேயிலைத் தோட்டங்களின் வழியே நடந்து வந்தாள் மலர். அவளுடைய கனிவான சிரிப்பும் சுபாவமும் ஊர்மக்கள் அனைவருக்கும் மிகவும் பிடிக்கும்.

அன்றைய தினம் சினிமா படப்பிடிப்பிற்காகத் தென்னிந்தியாவின் முன்னணி நடிகர் கார்த்திக் அந்த ஊருக்கு வந்திருந்தான். ஊரின் அமைதியைக் குலைக்கும் படப்பிடிப்பு பற்றி மலருக்குக் கடும் கோபம் இருந்தது. ஆனால் விதி அவர்கள் இருவரையும் ஒரு இக்கட்டான சூழ்நிலையில் ஒன்று சேர்த்தது.`
      }
    ]
  },
  {
    id: "aadhi-mudhal-antham",
    titleTa: "ஆதி முதல் அந்தம் வரை",
    titleEn: "Aadhi Mudhal Antham Varai",
    author: "டாக்டர் திலக்",
    genre: "அறிவியல் & மாயாஜாலம்",
    category: "scifi",
    rating: "4.9",
    reads: "110.8K",
    claps: 6700,
    coverImg: "assets/covers/aadhi_mudhal.svg",
    audioAvailable: true,
    audioDuration: "32m 00s",
    tag: "Sci-Fi Fantasy",
    summary: "காலப் பயணமும் பண்டைய தமிழ் நாகரிகத்தின் இரகசியங்களும் இணைந்த பிரம்மாண்ட அறிவியல் புதினம்.",
    chapters: [
      {
        number: 1,
        title: "அத்தியாயம் 1: கால இயந்திரம்",
        content: `ஆண்டு 2085. லெமூரியா ஆராய்ச்சிக் கூடத்தில் முனைவர் ஆர்யன் ஒரு புதிய கண்டுபிடிப்பை உலகிற்கு வெளிப்படுத்தினார். அது பண்டைய குமரிக்கண்டத்தின் வரைபடத்தை அடிப்படையாகக் கொண்டு இயங்கும் கால-வெவெளி அதிர்வு இயந்திரம்.

அவர் இயந்திரத்தைச் செயல்படுத்திய அடுத்த வினாடி, பல நூறு ஆண்டுகளுக்கு முன்பிருந்த சோழர் காலத்துத் துறைமுகப் பட்டினமான பூம்புகாரில் சென்று நின்றார்!`
      }
    ]
  }
];

// --- THEME COLOR PALETTES CONFIG & DYNAMIC WEBGL SWITCHER ---
const THEME_PALETTES = {
  violet: {
    fog: 0x07070d,
    colors: ['#7c3aed', '#06b6d4', '#f59e0b'],
    dot: '#a78bfa'
  },
  emerald: {
    fog: 0x040d0a,
    colors: ['#10b981', '#06b6d4', '#34d399'],
    dot: '#34d399'
  },
  crimson: {
    fog: 0x0d0507,
    colors: ['#e11d48', '#f59e0b', '#fb7185'],
    dot: '#fb7185'
  },
  midnight: {
    fog: 0x050b14,
    colors: ['#2563eb', '#06b6d4', '#60a5fa'],
    dot: '#60a5fa'
  },
  amber: {
    fog: 0x0f0a05,
    colors: ['#d97706', '#f59e0b', '#fbbf24'],
    dot: '#fbbf24'
  },
  light: {
    fog: 0xf8fafc,
    colors: ['#7c3aed', '#2563eb', '#f59e0b'],
    dot: '#7c3aed'
  }
};

function update3DCanvasColors(presetKey) {
  const palette = THEME_PALETTES[presetKey] || THEME_PALETTES.violet;
  
  if (scene && scene.fog) {
    scene.fog.color.setHex(palette.fog);
  }
  
  if (particlesMesh && particlesMesh.geometry) {
    const colorsAttr = particlesMesh.geometry.attributes.color;
    const positions = particlesMesh.geometry.attributes.position;
    const count = positions.count;
    
    const c1 = new THREE.Color(palette.colors[0]);
    const c2 = new THREE.Color(palette.colors[1]);
    const c3 = new THREE.Color(palette.colors[2]);

    for (let i = 0; i < count; i++) {
      let mixedColor = c1;
      const r = Math.random();
      if (r > 0.6) mixedColor = c2;
      else if (r > 0.3) mixedColor = c3;

      colorsAttr.setXYZ(i, mixedColor.r, mixedColor.g, mixedColor.b);
    }
    colorsAttr.needsUpdate = true;
  }
  
  const activeDot = document.getElementById('active-theme-dot');
  if (activeDot) {
    activeDot.style.background = palette.dot;
    activeDot.style.boxShadow = `0 0 10px ${palette.dot}`;
  }

  const floatingDot = document.getElementById('floating-theme-dot');
  if (floatingDot) {
    floatingDot.style.background = palette.dot;
    floatingDot.style.boxShadow = `0 0 10px ${palette.dot}`;
  }
}

function applyThemePreset(presetKey) {
  document.documentElement.setAttribute('data-theme', presetKey);
  localStorage.setItem('novelspace-theme-preset', presetKey);
  
  if (presetKey === 'light') {
    document.body.classList.add('light-theme');
  } else {
    document.body.classList.remove('light-theme');
  }

  const themeOptBtns = document.querySelectorAll('.theme-opt-btn');
  themeOptBtns.forEach(btn => {
    if (btn.getAttribute('data-theme-preset') === presetKey) {
      btn.classList.add('active');
    } else {
      btn.classList.remove('active');
    }
  });

  update3DCanvasColors(presetKey);

  const popover = document.getElementById('floating-theme-popover');
  if (popover) {
    popover.classList.remove('active');
  }
}
window.applyThemePreset = applyThemePreset;

function toggleThemePopover(e) {
  if (e) {
    if (e.stopPropagation) e.stopPropagation();
    if (e.preventDefault) e.preventDefault();
  }
  const popover = document.getElementById('floating-theme-popover');
  if (popover) {
    popover.classList.toggle('active');
  }
}
window.toggleThemePopover = toggleThemePopover;

function setMobileDrawerState(isOpen) {
  const mobileDrawer = document.getElementById('mobile-drawer');
  const toggleBtn = document.getElementById('mobile-menu-toggle-btn');
  if (!mobileDrawer) return;

  mobileDrawer.classList.toggle('active', isOpen);
  document.body.style.overflow = isOpen ? 'hidden' : '';
  if (toggleBtn) {
    toggleBtn.setAttribute('aria-expanded', isOpen ? 'true' : 'false');
  }

  if (isOpen) {
    const searchWrap = document.getElementById('nav-search-wrap');
    const searchBtn = document.getElementById('nav-search-toggle-btn');
    if (searchWrap && searchWrap.classList.contains('open')) {
      searchWrap.classList.remove('open');
      if (searchBtn) searchBtn.setAttribute('aria-expanded', 'false');
    }

    const profileWrap = document.getElementById('nav-profile-wrap');
    const profileBtn = document.getElementById('nav-profile-toggle-btn');
    if (profileWrap && profileWrap.classList.contains('open')) {
      profileWrap.classList.remove('open');
      if (profileBtn) profileBtn.setAttribute('aria-expanded', 'false');
    }
  }
}

function toggleMobileDrawer(event) {
  if (event) event.stopPropagation();
  const mobileDrawer = document.getElementById('mobile-drawer');
  if (!mobileDrawer) return;
  const shouldOpen = !mobileDrawer.classList.contains('active');
  setMobileDrawerState(shouldOpen);
}
window.toggleMobileDrawer = toggleMobileDrawer;

function closeMobileDrawer() {
  setMobileDrawerState(false);
}
window.closeMobileDrawer = closeMobileDrawer;
let currentLanguage = (typeof window.APP_LOCALE === 'string' && (window.APP_LOCALE === 'ta' || window.APP_LOCALE === 'en'))
  ? window.APP_LOCALE
  : (localStorage.getItem('novelspace-lang') || 'en');
localStorage.setItem('novelspace-lang', currentLanguage);

const SITE_TRANSLATIONS = {
  ta: {
    btnText: "தமிழ்",
    btnTitle: "Switch to English",
    tagline: "READ • WRITE • EXPRESS • INSPIRE",
    searchPlaceholder: "தேடுக...",
    heroStudioCta: "உங்கள் நாவலை உருவாக்குங்கள்",
    trendingTitle: "பிரபலமான நாவல்கள் (Trending Novels)",
    liveCompetitionsTitle: "நேரலை கதப் போட்டிகள்",
    readerVoicesTitle: "வாசகர்களின் குரல் (Reader Voices)",
    footerDesc: "தமிழ் இலக்கியங்கள், காதல்தொடர்கள் மற்றும் வரலாற்று காவியங்களை 3D முப்பரிமாண அனிமேஷன்கள் மற்றும் நேரலை ஒலி வடிவத்துடன் வாசிக்கும் புதிய அனுபவம்.",
    copyRight: "© 2026 PAPR NOVELSPACE 3D. அனைத்து உரிமைகளும் பாதுகாக்கப்பட்டவை."
  },
  en: {
    btnText: "EN",
    btnTitle: "Switch to தமிழ்",
    tagline: "READ • WRITE • EXPRESS • INSPIRE",
    searchPlaceholder: "Search novels, authors...",
    heroStudioCta: "Create Your Novel",
    trendingTitle: "Trending Novels",
    liveCompetitionsTitle: "Live Story Competitions",
    readerVoicesTitle: "Reader Voices & Reviews",
    footerDesc: "A next-generation 3D interactive reading platform for Tamil literature, romance series, and historical epics with live audio narration.",
    copyRight: "© 2026 PAPR NOVELSPACE 3D. All rights reserved."
  }
};

function toggleLanguage() {
  const nextLang = (currentLanguage === 'ta') ? 'en' : 'ta';
  currentLanguage = nextLang;
  localStorage.setItem('novelspace-lang', nextLang);
  applyLanguage(nextLang);

  if (window.LOCALE_SWITCH_URLS && window.LOCALE_SWITCH_URLS[nextLang]) {
    window.location.href = window.LOCALE_SWITCH_URLS[nextLang];
  }
}
window.toggleLanguage = toggleLanguage;

function applyLanguage(langKey) {
  currentLanguage = (langKey === 'ta') ? 'ta' : 'en';
  const langData = SITE_TRANSLATIONS[currentLanguage] || SITE_TRANSLATIONS.en;
  
  const floatingBtnText = document.getElementById('floating-lang-text');
  if (floatingBtnText) floatingBtnText.textContent = langData.btnText;
  const floatingBtn = document.getElementById('floating-lang-btn');
  if (floatingBtn) floatingBtn.setAttribute('title', langData.btnTitle);

  const headerBtnText = document.getElementById('header-lang-text');
  if (headerBtnText) headerBtnText.textContent = langData.btnText;
  const headerBtn = document.getElementById('header-lang-btn');
  if (headerBtn) headerBtn.setAttribute('title', langData.btnTitle);

  const searchInput = document.getElementById('main-search-input');
  if (searchInput) searchInput.setAttribute('placeholder', langData.searchPlaceholder);

  const heroStudioCta = document.getElementById('hero-studio-cta');
  if (heroStudioCta) heroStudioCta.textContent = langData.heroStudioCta;

  // Section titles
  const trendingHeaders = document.querySelectorAll('.novels-showcase-section .section-title');
  trendingHeaders.forEach(h => { h.textContent = langData.trendingTitle; });

  const compHeaders = document.querySelectorAll('.competitions-slider-section .section-title');
  compHeaders.forEach(h => { h.innerHTML = `${langData.liveCompetitionsTitle} <span class="live-badge">● Live</span>`; });

  const voiceHeaders = document.querySelectorAll('.voices-section .section-title');
  voiceHeaders.forEach(h => { h.textContent = langData.readerVoicesTitle; });

  if (typeof updateSlide === 'function') {
    updateSlide(currentHeroSlide);
  }

  renderNovelGrid();
  renderAllIcons();
}

// --- 2. THREE.JS 3D BACKGROUND CANVAS SCENE ---
let scene, camera, renderer, particlesMesh;

function init3DBackground() {
  const canvas = document.getElementById('webgl-canvas');
  if (!canvas) return;

  scene = new THREE.Scene();
  scene.fog = new THREE.FogExp2(0x07070d, 0.0015);

  camera = new THREE.PerspectiveCamera(75, window.innerWidth / window.innerHeight, 0.1, 1000);
  camera.position.z = 30;

  renderer = new THREE.WebGLRenderer({ canvas: canvas, alpha: true, antialias: true });
  renderer.setSize(window.innerWidth, window.innerHeight);
  renderer.setPixelRatio(Math.min(window.devicePixelRatio, 2));

  // Particles Particle Starfield / Paper Dust System
  const particleCount = 700;
  const geometry = new THREE.BufferGeometry();
  const positions = new Float32Array(particleCount * 3);
  const colors = new Float32Array(particleCount * 3);

  const colorViolet = new THREE.Color('#7c3aed');
  const colorCyan = new THREE.Color('#06b6d4');
  const colorGold = new THREE.Color('#f59e0b');

  for (let i = 0; i < particleCount; i++) {
    positions[i * 3] = (Math.random() - 0.5) * 120;
    positions[i * 3 + 1] = (Math.random() - 0.5) * 120;
    positions[i * 3 + 2] = (Math.random() - 0.5) * 120;

    let mixedColor = colorViolet;
    const r = Math.random();
    if (r > 0.6) mixedColor = colorCyan;
    else if (r > 0.3) mixedColor = colorGold;

    colors[i * 3] = mixedColor.r;
    colors[i * 3 + 1] = mixedColor.g;
    colors[i * 3 + 2] = mixedColor.b;
  }

  geometry.setAttribute('position', new THREE.BufferAttribute(positions, 3));
  geometry.setAttribute('color', new THREE.BufferAttribute(colors, 3));

  // Create subtle paper-like floating 3D particle material
  const material = new THREE.PointsMaterial({
    size: 0.8,
    vertexColors: true,
    transparent: true,
    opacity: 0.7,
    blending: THREE.AdditiveBlending
  });

  particlesMesh = new THREE.Points(geometry, material);
  scene.add(particlesMesh);

  // Lighting
  const ambientLight = new THREE.AmbientLight(0xffffff, 0.6);
  scene.add(ambientLight);

  const pointLight = new THREE.PointLight(0x7c3aed, 2, 50);
  pointLight.position.set(10, 10, 20);
  scene.add(pointLight);

  // Mouse tilt tracking
  let mouseX = 0, mouseY = 0;
  window.addEventListener('mousemove', (e) => {
    mouseX = (e.clientX - window.innerWidth / 2) * 0.0005;
    mouseY = (e.clientY - window.innerHeight / 2) * 0.0005;
    pointLight.position.x = (e.clientX / window.innerWidth) * 40 - 20;
    pointLight.position.y = -(e.clientY / window.innerHeight) * 40 + 20;
  });

  // Apply initial stored theme if present
  const savedTheme = localStorage.getItem('novelspace-theme-preset') || 'violet';
  applyThemePreset(savedTheme);

  // Render Loop
  function animate() {
    requestAnimationFrame(animate);
    if (particlesMesh) {
      particlesMesh.rotation.y += 0.0008;
      particlesMesh.rotation.x += 0.0004;
      particlesMesh.rotation.y += mouseX * 0.05;
      particlesMesh.rotation.x += mouseY * 0.05;
    }
    renderer.render(scene, camera);
  }
  animate();

  // Resize Listener
  window.addEventListener('resize', () => {
    camera.aspect = window.innerWidth / window.innerHeight;
    camera.updateProjectionMatrix();
    renderer.setSize(window.innerWidth, window.innerHeight);
  });
}

// --- 3. UI RENDERER & INTERACTORS ---

// Render Novel Grid Cards
function renderNovelGrid(filterCategory = 'all', searchQuery = '') {
  const gridContainer = document.getElementById('novels-grid-container');
  if (!gridContainer) return;

  if (Array.isArray(window.PUBLIC_POSTS)) {
    renderPublicPostGrid(gridContainer, filterCategory, searchQuery);
    return;
  }

  gridContainer.innerHTML = '';

  const filtered = NOVELS_DATA.filter(novel => {
    const slugKey = (filterCategory || 'all').toLowerCase();
    const novelCat = (novel.category || '').toLowerCase();
    const novelGenre = (novel.genre || '').toLowerCase();

    const matchesCat = (
      slugKey === 'all' ||
      novelCat === slugKey ||
      slugKey.includes(novelCat) ||
      novelCat.includes(slugKey) ||
      (novelGenre && (slugKey.includes(novelGenre) || novelGenre.includes(slugKey)))
    );
    const matchesSearch = novel.titleTa.toLowerCase().includes(searchQuery.toLowerCase()) || 
                          novel.titleEn.toLowerCase().includes(searchQuery.toLowerCase()) ||
                          novel.author.toLowerCase().includes(searchQuery.toLowerCase());
    return matchesCat && matchesSearch;
  });

  if (filtered.length === 0) {
    gridContainer.innerHTML = `
      <div style="grid-column: 1 / -1; text-align: center; padding: 4rem 1rem; color: var(--text-muted);">
        <i data-lucide="book-open" style="width: 48px; height: 48px; margin-bottom: 1rem; opacity: 0.5;"></i>
        <h3>நாவல்கள் எதுவும் கிடைக்கவில்லை</h3>
        <p>வேறு பிரிவுகளைத் தேர்ந்தெடுத்து முயற்சிக்கவும்.</p>
      </div>
    `;
    lucide.createIcons();
    return;
  }

  filtered.forEach(novel => {
    const cardEl = document.createElement('div');
    cardEl.className = 'novel-3d-card';
    cardEl.setAttribute('data-id', novel.id);

    cardEl.innerHTML = `
      <div class="card-inner">
        <div class="book-cover-wrap">
          <img src="${novel.coverImg}" alt="${novel.titleEn}" class="book-cover-img" onerror="this.onerror=null; this.src='assets/covers/ponniyin_selvan.svg';">
          <span class="book-badge-3d">${novel.tag}</span>
          ${novel.audioAvailable ? `<div class="audio-tag" title="Audio Book Available"><i data-lucide="headphones" style="width: 16px; height: 16px;"></i></div>` : ''}
        </div>
        <div class="novel-details">
          <span class="novel-genre">${novel.genre}</span>
          <h4 class="novel-title-ta">${(typeof currentLanguage !== 'undefined' && currentLanguage === 'en') ? novel.titleEn : novel.titleTa}</h4>
          <p class="novel-author">${novel.author}</p>
          <div class="card-footer-meta">
            <span class="meta-rating"><i data-lucide="star" style="width: 14px; height: 14px; fill: var(--accent-gold);"></i> ${novel.rating}</span>
            <span><i data-lucide="eye" style="width: 14px; height: 14px;"></i> ${novel.reads}</span>
            <span class="clap-count-btn" onclick="triggerClap(event, '${novel.id}')" title="Give Claps">
              <i data-lucide="heart" style="width: 14px; height: 14px; color: var(--accent-rose);"></i> <span id="clap-${novel.id}">${novel.claps}</span>
            </span>
          </div>
        </div>
      </div>
    `;

    // Click to Open 3D Reader Modal
    cardEl.addEventListener('click', (e) => {
      if (!e.target.closest('.clap-count-btn')) {
        openReaderModal(novel.id);
      }
    });

    gridContainer.appendChild(cardEl);
  });

  renderAllIcons();
  setup3DTiltEffect();
}

function renderPublicPostGrid(container, filterCategory, searchQuery) {
  container.replaceChildren();

  const categorySlug = (filterCategory || 'all').toLocaleLowerCase();
  const query = searchQuery.trim().toLocaleLowerCase();
  const posts = window.PUBLIC_POSTS.filter(post => {
    const matchesCategory = categorySlug === 'all' || post.category_slug.toLocaleLowerCase() === categorySlug;
    const searchableText = `${post.title} ${post.summary || ''} ${post.category} ${post.author}`.toLocaleLowerCase();
    return matchesCategory && searchableText.includes(query);
  });

  if (posts.length === 0) {
    const emptyState = document.createElement('div');
    emptyState.className = 'public-posts-empty';
    emptyState.textContent = 'No published posts found.';
    container.appendChild(emptyState);
    return;
  }

  posts.forEach(post => {
    const link = document.createElement('a');
    link.className = 'novel-3d-card public-post-card';
    link.href = post.url;
    link.setAttribute('aria-label', post.title);

    const card = document.createElement('div');
    card.className = 'card-inner';

    const cover = document.createElement('div');
    cover.className = 'book-cover-wrap';

    const image = document.createElement('img');
    image.className = 'book-cover-img';
    image.src = post.image;
    image.alt = post.title;
    cover.appendChild(image);

    const details = document.createElement('div');
    details.className = 'novel-details';

    const category = document.createElement('span');
    category.className = 'novel-genre';
    category.textContent = post.category || post.format;

    const title = document.createElement('h4');
    title.className = 'novel-title-ta';
    title.textContent = post.title;

    const author = document.createElement('p');
    author.className = 'novel-author';
    author.textContent = post.author;

    const summary = document.createElement('p');
    summary.className = 'public-post-summary';
    summary.textContent = post.summary || '';

    const ratingMeta = document.createElement('div');
    ratingMeta.className = 'card-footer-meta';
    const avg = post.rating_avg || '0.0';
    const cnt = Number(post.rating_count || 0);
    const metaRatingSpan = document.createElement('span');
    metaRatingSpan.className = 'meta-rating';
    metaRatingSpan.style.color = '#f59e0b';
    metaRatingSpan.style.fontWeight = '700';
    metaRatingSpan.textContent = `★ ${avg} `;
    const metaCountSpan = document.createElement('span');
    metaCountSpan.style.color = 'var(--text-muted)';
    metaCountSpan.style.fontWeight = '500';
    metaCountSpan.textContent = `(${cnt})`;
    metaRatingSpan.appendChild(metaCountSpan);
    ratingMeta.appendChild(metaRatingSpan);

    details.append(category, title, author, summary, ratingMeta);
    card.append(cover, details);
    link.appendChild(card);
    container.appendChild(link);
  });

  setup3DTiltEffect();
}

// Category filter helper function for footer & navigation
function filterByCategory(catKey) {
  const filterPills = document.querySelectorAll('.pill-btn');
  filterPills.forEach(p => {
    if (p.getAttribute('data-category') === catKey) {
      p.classList.add('active');
    } else {
      p.classList.remove('active');
    }
  });
  const searchInput = document.getElementById('main-search-input');
  const searchVal = searchInput ? searchInput.value : '';
  renderNovelGrid(catKey, searchVal);
  const gridSection = document.querySelector('.novels-showcase-section');
  if (gridSection) {
    gridSection.scrollIntoView({ behavior: 'smooth' });
  }
}

// 3D Card Perspective Tilt Effect
function setup3DTiltEffect() {
  const cards = document.querySelectorAll('.novel-3d-card');
  cards.forEach(card => {
    const inner = card.querySelector('.card-inner');
    card.addEventListener('mousemove', (e) => {
      const rect = card.getBoundingClientRect();
      const x = e.clientX - rect.left;
      const y = e.clientY - rect.top;
      const centerX = rect.width / 2;
      const centerY = rect.height / 2;
      
      const rotateX = ((y - centerY) / centerY) * -12;
      const rotateY = ((x - centerX) / centerX) * 12;

      inner.style.transform = `translateY(-8px) rotateX(${rotateX}deg) rotateY(${rotateY}deg)`;
    });

    card.addEventListener('mouseleave', () => {
      inner.style.transform = `translateY(0deg) rotateX(0deg) rotateY(0deg)`;
    });
  });
}

// --- 4. READER ENGINE MODAL ---
let currentNovel = null;
let currentChapterIdx = 0;
let isAudioPlaying = false;
let audioSynth = window.speechSynthesis;
let currentUtterance = null;

function openReaderModal(novelId) {
  currentNovel = NOVELS_DATA.find(n => n.id === novelId);
  if (!currentNovel) return;

  currentChapterIdx = 0;
  const modal = document.getElementById('reader-modal');
  modal.classList.add('active');
  document.body.style.overflow = 'hidden';

  // Set Info
  document.getElementById('reader-novel-title').textContent = currentNovel.titleTa;
  document.getElementById('reader-novel-author').textContent = currentNovel.author;

  renderChapterText();
  
  // Audio Player Toggle Visibility
  const audioBar = document.getElementById('reader-audio-bar');
  if (currentNovel.audioAvailable) {
    audioBar.style.display = 'flex';
    document.getElementById('audio-title-text').textContent = `${currentNovel.titleTa} (ஒலி வடிவம்)`;
  } else {
    audioBar.style.display = 'none';
  }
}

function closeReaderModal() {
  const modal = document.getElementById('reader-modal');
  modal.classList.remove('active');
  document.body.style.overflow = 'auto';
  stopAudioNarration();
}

function renderChapterText() {
  const chapter = currentNovel.chapters[currentChapterIdx];
  const sheet = document.getElementById('reader-paper-sheet');
  
  sheet.innerHTML = `
    <h2 class="chapter-heading">${chapter.title}</h2>
    <div class="chapter-text" id="chapter-content-body">
      ${chapter.content.split('\n\n').map(para => `<p>${para}</p>`).join('')}
    </div>
    
    <div style="display: flex; justify-content: space-between; margin-top: 3rem; padding-top: 1.5rem; border-top: 1px solid rgba(255,255,255,0.1);">
      <button class="action-btn" onclick="changeChapter(-1)" ${currentChapterIdx === 0 ? 'disabled style="opacity:0.4;"' : ''}>
        <i data-lucide="chevron-left"></i> முந்தைய அத்தியாயம்
      </button>
      <button class="action-btn btn-primary" onclick="changeChapter(1)" ${currentChapterIdx === currentNovel.chapters.length - 1 ? 'disabled style="opacity:0.4;"' : ''}>
        அடுத்த அத்தியாயம் <i data-lucide="chevron-right"></i>
      </button>
    </div>
  `;
  
  renderAllIcons();
}

function changeChapter(dir) {
  const newIdx = currentChapterIdx + dir;
  if (newIdx >= 0 && newIdx < currentNovel.chapters.length) {
    currentChapterIdx = newIdx;
    stopAudioNarration();
    renderChapterText();
    document.getElementById('reader-body-scroll').scrollTop = 0;
  }
}

// Reader Theme Customizer
function setReaderTheme(themeName) {
  const sheet = document.getElementById('reader-paper-sheet');
  sheet.classList.remove('sepia-theme', 'light-theme');
  if (themeName === 'sepia') sheet.classList.add('sepia-theme');
  else if (themeName === 'light') sheet.classList.add('light-theme');
}

// Font Size Controls
let currentFontSize = 1.15;
function adjustReaderFontSize(delta) {
  currentFontSize = Math.max(0.9, Math.min(1.6, currentFontSize + delta));
  const contentBody = document.getElementById('chapter-content-body');
  if (contentBody) contentBody.style.fontSize = `${currentFontSize}rem`;
}

// --- 5. AUDIO NARRATION PLAYER (Web Speech Synth) ---
function toggleAudioNarration() {
  const playIcon = document.getElementById('audio-play-icon');
  
  if (isAudioPlaying) {
    stopAudioNarration();
  } else {
    if (!currentNovel) return;
    const chapter = currentNovel.chapters[currentChapterIdx];
    
    if (audioSynth) {
      audioSynth.cancel();
      currentUtterance = new SpeechSynthesisUtterance(chapter.content);
      currentUtterance.lang = 'ta-IN'; // Tamil Speech
      currentUtterance.rate = 0.95;

      currentUtterance.onend = () => {
        stopAudioNarration();
      };

      audioSynth.speak(currentUtterance);
      isAudioPlaying = true;
      playIcon.setAttribute('data-lucide', 'pause');
      renderAllIcons();
    }
  }
}

function stopAudioNarration() {
  if (audioSynth) audioSynth.cancel();
  isAudioPlaying = false;
  const playIcon = document.getElementById('audio-play-icon');
  if (playIcon) {
    playIcon.setAttribute('data-lucide', 'play');
    renderAllIcons();
  }
}

// --- 6. CLAP / READER VOICE INTERACTION ---
function triggerClap(event, novelId) {
  event.stopPropagation();
  const novel = NOVELS_DATA.find(n => n.id === novelId);
  if (novel) {
    novel.claps += 1;
    const countEl = document.getElementById(`clap-${novelId}`);
    if (countEl) countEl.textContent = novel.claps;

    // Create floating +1 particle effect
    const particle = document.createElement('div');
    particle.className = 'clap-particle';
    particle.textContent = '👏 +1';
    particle.style.left = `${event.clientX}px`;
    particle.style.top = `${event.clientY}px`;
    document.body.appendChild(particle);

    setTimeout(() => particle.remove(), 1000);
  }
}

// --- 7. 3D BOOK STUDIO CUSTOMIZER MODAL ---
function openStudioModal() {
  const studio = document.getElementById('studio-modal');
  studio.classList.add('active');
  updateStudioPreview();
}

function closeStudioModal() {
  const studio = document.getElementById('studio-modal');
  studio.classList.remove('active');
}

function updateStudioPreview() {
  const title = document.getElementById('studio-title-input').value || 'என் கவிதை உலகம்';
  const author = document.getElementById('studio-author-input').value || 'உங்கள் பெயர்';
  const color = document.getElementById('studio-color-input').value || '#7c3aed';

  const preview = document.getElementById('preview-3d-book');
  preview.style.background = `linear-gradient(135deg, ${color}, #07070d)`;
  document.getElementById('preview-book-title').textContent = title;
  document.getElementById('preview-book-author').textContent = author;
}

// --- AUTO SLIDING CATEGORY FILTER PILLS ENGINE ---
function initAutoSlidePills() {
  const container = document.querySelector('.filter-pills');
  if (!container) return;

  let isPaused = false;
  let scrollSpeed = 0.8;
  let direction = 1;

  container.addEventListener('mouseenter', () => { isPaused = true; });
  container.addEventListener('mouseleave', () => { isPaused = false; });
  container.addEventListener('touchstart', () => { isPaused = true; }, { passive: true });
  container.addEventListener('touchend', () => {
    setTimeout(() => { isPaused = false; }, 2500);
  }, { passive: true });

  function autoScrollLoop() {
    if (!isPaused && container.scrollWidth > container.clientWidth) {
      container.scrollLeft += scrollSpeed * direction;

      if (container.scrollLeft + container.clientWidth >= container.scrollWidth - 2) {
        direction = -1;
      } else if (container.scrollLeft <= 2) {
        direction = 1;
      }
    }
    requestAnimationFrame(autoScrollLoop);
  }

  requestAnimationFrame(autoScrollLoop);
}

// Generic Auto Sliding Carousel Engine (for Competitions & Voices Carousels)
function initAutoSlideCarousel(selector, speed = 0.8) {
  const container = document.querySelector(selector);
  if (!container) return;

  let isPaused = false;
  let direction = 1;

  container.addEventListener('mouseenter', () => { isPaused = true; });
  container.addEventListener('mouseleave', () => { isPaused = false; });
  container.addEventListener('touchstart', () => { isPaused = true; }, { passive: true });
  container.addEventListener('touchend', () => {
    setTimeout(() => { isPaused = false; }, 2500);
  }, { passive: true });

  function autoScrollLoop() {
    if (!isPaused && container.scrollWidth > container.clientWidth) {
      container.scrollLeft += speed * direction;

      if (container.scrollLeft + container.clientWidth >= container.scrollWidth - 2) {
        direction = -1;
      } else if (container.scrollLeft <= 2) {
        direction = 1;
      }
    }
    requestAnimationFrame(autoScrollLoop);
  }

  requestAnimationFrame(autoScrollLoop);
}

// --- HERO 3D SLIDER CAROUSEL DATA & ENGINE ---
const HERO_SLIDES_DATA = [
  {
    novelId: "ponniyin-selvan",
    tagTa: "புதிய 3D வாசிப்பு அனுபவம்",
    titleTa: "தமிழ் இலக்கியங்களின் முப்பரிமாண உலகம்",
    descTa: "பொன்னியின் செல்வன் முதல் நவீன காதல் தொடர்கள் வரை அனைத்து தமிழ் நாவல்களையும் 3D ஸ்பேஷியல் அனிமேஷன்கள் மற்றும் நேரலை ஒலி வடிவத்துடன் வாசியுங்கள்.",
    ctaTa: "பொன்னியின் செல்வன் வாசி",
    tagEn: "Next-Gen 3D Reading Experience",
    titleEn: "The 3D World of Tamil Literature",
    descEn: "Experience iconic Tamil literature, romantic series, and historical epics in immersive 3D spatial canvas with live audio narration.",
    ctaEn: "Read Ponniyin Selvan",
    cover: "assets/covers/ponniyin_selvan.svg"
  },
  {
    novelId: "en-mogath-theeye",
    tagTa: "டிரெண்டிங் #1 காதல் தொடர்",
    titleTa: "என் மோகத் தீயே.. என் தாபத் திமிரே..",
    descTa: "முரண்பாடுகளும் அடங்காத காதலும் மோதிக்கொள்ளும் நவீன காதல் காவியம். நிலா கிருஷியின் புகழ்பெற்ற தொடர்கதை 3D பதிப்பில்!",
    ctaTa: "காதல் கதை வாசி",
    tagEn: "Trending #1 Romantic Story",
    titleEn: "En Mogath Theeye",
    descEn: "A modern romantic saga where conflicting personalities and intense love collide. Read Nila Krishi's famous series in 3D!",
    ctaEn: "Read Romance Novel",
    cover: "assets/covers/en_mogath_theeye.svg"
  },
  {
    novelId: "vanjathin-madiyil",
    tagTa: "க்ரைம் & த்ரில்லர் நாவல்",
    titleTa: "வஞ்சத்தின் மடியில் மலர்ந்த காதல்",
    descTa: "பழிவாங்க வந்தவள் எதிரியின் தம்பியைக் காதலிக்கும் விறுவிறுப்பான க்ரைம் த்ரில்லர். வியா ஸ்ரீயின் பரபரப்பான நாவல்.",
    ctaTa: "த்ரில்லர் கதை வாசி",
    tagEn: "Dark Romance & Crime Thriller",
    titleEn: "Vanjathin Madiyil Malartha Kaadhal",
    descEn: "A thrilling story of revenge turning into passion when a woman falls for her enemy's brother.",
    ctaEn: "Read Thriller Novel",
    cover: "assets/covers/vanjathin_madiyil.svg"
  },
  {
    novelId: "aadhi-mudhal-antham",
    tagTa: "அறிவியல் காலப் பயணம்",
    titleTa: "ஆதி முதல் அந்தம் வரை (2085)",
    descTa: "காலப் பயணமும் பண்டைய தமிழ் குமரிக்கண்டத்தின் இரகசியங்களும் இணைந்த பிரம்மாண்ட அறிவியல் புதினம்.",
    ctaTa: "அறிவியல் கதை வாசி",
    tagEn: "Sci-Fi Time Travel Epic",
    titleEn: "Aadhi Mudhal Antham Varai (2085)",
    descEn: "An epic science fiction novel blending time travel technology with ancient Lemuria secrets.",
    ctaEn: "Read Sci-Fi Novel",
    cover: "assets/covers/aadhi_mudhal.svg"
  }
];

let currentHeroSlide = 0;
let heroAutoSlideInterval = null;

function updateSlide(slideIdx) {
  currentHeroSlide = (slideIdx + HERO_SLIDES_DATA.length) % HERO_SLIDES_DATA.length;
  const slide = HERO_SLIDES_DATA[currentHeroSlide];
  const isEn = (typeof currentLanguage !== 'undefined' && currentLanguage === 'en');

  const tagVal = isEn ? (slide.tagEn || slide.tagTa) : slide.tagTa;
  const titleVal = isEn ? (slide.titleEn || slide.titleTa) : slide.titleTa;
  const descVal = isEn ? (slide.descEn || slide.descTa) : slide.descTa;
  const ctaVal = isEn ? (slide.ctaEn || slide.ctaTa) : slide.ctaTa;

  const content = document.getElementById('hero-content');
  if (window.gsap && content) {
    gsap.to(content, { opacity: 0.3, duration: 0.2, onComplete: () => {
      const tagEl = document.getElementById('hero-tag-text');
      if (tagEl) tagEl.textContent = tagVal;
      const titleEl = document.getElementById('hero-title');
      if (titleEl) titleEl.textContent = titleVal;
      const descEl = document.getElementById('hero-desc');
      if (descEl) descEl.textContent = descVal;
      const ctaEl = document.getElementById('hero-cta-text');
      if (ctaEl) ctaEl.textContent = ctaVal;
      const ctaBtn = document.getElementById('hero-primary-cta');
      if (ctaBtn) ctaBtn.setAttribute('onclick', `openReaderModal('${slide.novelId}')`);
      gsap.to(content, { opacity: 1, duration: 0.3 });
    }});
  } else {
    const tagEl = document.getElementById('hero-tag-text');
    if (tagEl) tagEl.textContent = tagVal;
    const titleEl = document.getElementById('hero-title');
    if (titleEl) titleEl.textContent = titleVal;
    const descEl = document.getElementById('hero-desc');
    if (descEl) descEl.textContent = descVal;
    const ctaEl = document.getElementById('hero-cta-text');
    if (ctaEl) ctaEl.textContent = ctaVal;
    const ctaBtn = document.getElementById('hero-primary-cta');
    if (ctaBtn) ctaBtn.setAttribute('onclick', `openReaderModal('${slide.novelId}')`);
  }

  const dots = document.querySelectorAll('.hero-dot');
  dots.forEach((dot, idx) => {
    dot.classList.toggle('active', idx === currentHeroSlide);
  });

  const cards = document.querySelectorAll('#hero-card-stack .stacked-card');
  const positions = ['pos-front', 'pos-mid-right', 'pos-mid-left', 'pos-back'];
  cards.forEach((card, idx) => {
    card.className = 'stacked-card';
    const posIdx = (idx - currentHeroSlide + HERO_SLIDES_DATA.length) % HERO_SLIDES_DATA.length;
    card.classList.add(positions[posIdx]);
  });
}

function initHero3DSlider() {
  const section = document.getElementById('hero-slider-section');
  const prevBtn = document.getElementById('hero-prev-btn');
  const nextBtn = document.getElementById('hero-next-btn');
  const dots = document.querySelectorAll('.hero-dot');
  const cards = document.querySelectorAll('#hero-card-stack .stacked-card');

  if (!section || cards.length === 0) return;

  if (prevBtn) prevBtn.addEventListener('click', () => { updateSlide(currentHeroSlide - 1); resetAutoPlay(); });
  if (nextBtn) nextBtn.addEventListener('click', () => { updateSlide(currentHeroSlide + 1); resetAutoPlay(); });

  dots.forEach(dot => {
    dot.addEventListener('click', () => {
      const idx = parseInt(dot.getAttribute('data-slide'));
      updateSlide(idx);
      resetAutoPlay();
    });
  });

  cards.forEach((card, idx) => {
    card.addEventListener('click', () => {
      if (idx === currentHeroSlide) {
        openReaderModal(HERO_SLIDES_DATA[idx].novelId);
      } else {
        updateSlide(idx);
        resetAutoPlay();
      }
    });
  });

  function startAutoPlay() {
    stopAutoPlay();
    heroAutoSlideInterval = setInterval(() => {
      updateSlide(currentHeroSlide + 1);
    }, 3500);
  }

  function stopAutoPlay() {
    if (heroAutoSlideInterval) clearInterval(heroAutoSlideInterval);
  }

  function resetAutoPlay() {
    startAutoPlay();
  }

  section.addEventListener('mouseenter', stopAutoPlay);
  section.addEventListener('mouseleave', startAutoPlay);
  section.addEventListener('touchstart', stopAutoPlay, { passive: true });
  section.addEventListener('touchend', () => { setTimeout(startAutoPlay, 3000); }, { passive: true });

  startAutoPlay();
}

// --- 8. INITIALIZATION ON DOM READY ---
document.addEventListener('DOMContentLoaded', () => {
  // Initialize 3D Canvas Background
  init3DBackground();

  // Apply Language Preference & Render Grid
  applyLanguage(currentLanguage);

  // Initialize Hero 3D Slider Carousel
  initHero3DSlider();

  // Initialize Auto Sliding Carousels
  initAutoSlidePills();
  initAutoSlideCarousel('#competitions-carousel', 0.95);
  initAutoSlideCarousel('.voices-carousel', 0.85);

  // Category Filter Pill Click Handlers
  const filterPills = document.querySelectorAll('.pill-btn');
  filterPills.forEach(pill => {
    pill.addEventListener('click', () => {
      filterPills.forEach(p => p.classList.remove('active'));
      pill.classList.add('active');
      const cat = pill.getAttribute('data-category');
      renderNovelGrid(cat, document.getElementById('main-search-input').value);
    });
  });

  // Search Input Handler
  const searchInput = document.getElementById('main-search-input');
  if (searchInput) {
    searchInput.addEventListener('input', (e) => {
      const categoryContainer = document.getElementById('category-novels-container');
      if (categoryContainer) {
        const query = e.target.value.trim().toLocaleLowerCase();
        const cards = categoryContainer.querySelectorAll('.novel-3d-card');
        cards.forEach((card) => {
          card.hidden = !card.textContent.toLocaleLowerCase().includes(query);
        });
        return;
      }

      const activePill = document.querySelector('.pill-btn.active');
      const cat = activePill ? activePill.getAttribute('data-category') : 'all';
      renderNovelGrid(cat, e.target.value);
    });
  }

  // Bind Theme Color Option Buttons (Unconditional)
  const themeOptBtns = document.querySelectorAll('.theme-opt-btn');
  themeOptBtns.forEach(btn => {
    btn.addEventListener('click', () => {
      const preset = btn.getAttribute('data-theme-preset');
      applyThemePreset(preset);
      const popover = document.getElementById('floating-theme-popover');
      if (popover) popover.classList.remove('active');
    });
  });

  // Floating Theme Switcher Widget Outside Click Handler
  document.addEventListener('click', (e) => {
    const popover = document.getElementById('floating-theme-popover');
    const widget = document.querySelector('.floating-theme-widget');
    const headerBtn = document.getElementById('header-theme-btn');
    if (popover && popover.classList.contains('active')) {
      if (
        (widget && (widget.contains(e.target) || e.target.closest('.floating-theme-widget'))) ||
        (headerBtn && (headerBtn.contains(e.target) || e.target.closest('#header-theme-btn')))
      ) {
        return;
      }
      popover.classList.remove('active');
    }
  });

  // Restore saved theme preset and language on page load
  const savedPreset = localStorage.getItem('novelspace-theme-preset') || 'violet';
  applyThemePreset(savedPreset);

  const savedLang = (typeof window.APP_LOCALE === 'string' && (window.APP_LOCALE === 'ta' || window.APP_LOCALE === 'en'))
    ? window.APP_LOCALE
    : (localStorage.getItem('novelspace-lang') || 'en');
  applyLanguage(savedLang);

  // Expose handlers on window globally
  window.toggleLanguage = toggleLanguage;
  window.applyLanguage = applyLanguage;
  window.applyThemePreset = applyThemePreset;
  window.filterByCategory = filterByCategory;
  window.openReaderModal = openReaderModal;
  window.closeReaderModal = closeReaderModal;
  window.adjustReaderFontSize = adjustReaderFontSize;
  window.setReaderTheme = setReaderTheme;
  window.toggleAudioNarration = toggleAudioNarration;
  window.stopAudioNarration = stopAudioNarration;
  window.openStudioModal = openStudioModal;
  window.closeStudioModal = closeStudioModal;
  window.updateStudioPreview = updateStudioPreview;
  window.triggerClap = triggerClap;

  // Studio Input Listeners
  ['studio-title-input', 'studio-author-input', 'studio-color-input'].forEach(id => {
    const input = document.getElementById(id);
    if (input) input.addEventListener('input', updateStudioPreview);
  });

  // Render all static Lucide icons on page load
  renderAllIcons();

  // Footer Newsletter AJAX Submission (progressive enhancement)
  const newsletterForm = document.getElementById('footer-newsletter-form');
  if (newsletterForm) {
    newsletterForm.addEventListener('submit', async (e) => {
      e.preventDefault();
      const feedback = document.getElementById('footer-newsletter-feedback');
      const submitBtn = newsletterForm.querySelector('button[type="submit"]');
      const emailInput = newsletterForm.querySelector('input[name="email"]');
      const csrfToken = newsletterForm.querySelector('input[name="_token"]')?.value || '';

      if (submitBtn) submitBtn.disabled = true;
      try {
        const res = await fetch(newsletterForm.action, {
          method: 'POST',
          headers: {
            'Accept': 'application/json',
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': csrfToken
          },
          body: JSON.stringify({ email: emailInput ? emailInput.value : '' })
        });
        const data = await res.json().catch(() => ({}));
        if (window.NvFormValidation) window.NvFormValidation.clearFormErrors(newsletterForm);
        if (feedback) {
          if (res.ok) {
            feedback.innerHTML = `<span style="color: #6ee7b7;">${data.message || 'Thank you for subscribing!'}</span>`;
            if (emailInput) emailInput.value = '';
          } else if (res.status === 409) {
            feedback.innerHTML = `<span style="color: #93c5fd;">${data.message || 'This email is already subscribed.'}</span>`;
          } else {
            if (data.errors && window.NvFormValidation) {
              window.NvFormValidation.applyServerErrors(newsletterForm, data.errors);
              feedback.innerHTML = '';
            } else {
              const msg = (data.errors && data.errors.email && data.errors.email[0]) || data.message || 'Please enter a valid email address.';
              feedback.innerHTML = `<span style="color: #fca5a5;">${msg}</span>`;
            }
          }
        }
      } catch (err) {
        if (feedback) {
          feedback.innerHTML = '<span style="color: #fca5a5;">Unable to subscribe right now. Please try again.</span>';
        }
      } finally {
        if (submitBtn) submitBtn.disabled = false;
      }
    });
  }

  // Global Double-Submit Protection for standard POST forms
  document.addEventListener('submit', (e) => {
    const form = e.target;
    if (!form || form.tagName !== 'FORM') return;
    if (form.id === 'footer-newsletter-form' || form.hasAttribute('onsubmit')) return;
    if ((form.method || 'get').toLowerCase() === 'get') return;
    if (form.dataset.submitting === 'true') {
      e.preventDefault();
      return;
    }
    form.dataset.submitting = 'true';
    const buttons = form.querySelectorAll('button[type="submit"], input[type="submit"]');
    buttons.forEach((btn) => { btn.disabled = true; });
    setTimeout(() => {
      delete form.dataset.submitting;
      buttons.forEach((btn) => { btn.disabled = false; });
    }, 6000);
  });
});
