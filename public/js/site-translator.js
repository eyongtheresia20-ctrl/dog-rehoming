(function () {
    const STORAGE_KEY = 'site_language';
    const DEFAULT_META = { code: 'en', flag: '🌐', label: 'EN', display: 'English (EN)' };

    const LANG_META = {
        en: { code: 'en', flag: '🌐', label: 'EN', display: 'English (EN)' },
        fr: { code: 'fr', flag: '🌐', label: 'FR', display: 'Français (FR)' },
        es: { code: 'es', flag: '🌐', label: 'ES', display: 'Español (ES)' },
        de: { code: 'de', flag: '🌐', label: 'DE', display: 'Deutsch (DE)' },
        ar: { code: 'ar', flag: '🌐', label: 'AR', display: 'العربية (AR)' },
        sw: { code: 'sw', flag: '🌐', label: 'SW', display: 'Kiswahili (SW)' },
        ha: { code: 'ha', flag: '🌐', label: 'HA', display: 'Hausa (HA)' },
        yo: { code: 'yo', flag: '🌐', label: 'YO', display: 'Yorùbá (YO)' },
        zu: { code: 'zu', flag: '🌐', label: 'ZU', display: 'isiZulu (ZU)' },
        am: { code: 'am', flag: '🌐', label: 'AM', display: 'አማርኛ (AM)' },
        af: { code: 'af', flag: '🌐', label: 'AF', display: 'Afrikaans (AF)' }
    };

    const RAW_PHRASES = [
        // Navbar & Shared Navigation
        ['Home', { es: 'Inicio', fr: 'Accueil', de: 'Startseite', ar: 'الرئيسية', sw: 'Nyumbani', ha: 'Gida', yo: 'Ilé', zu: 'Ikhaya', am: 'ዋና ገጽ', af: 'Tuis' }],
        ['About Us', { es: 'Sobre Nosotros', fr: 'À Propos', de: 'Über Uns', ar: 'من نحن', sw: 'Kuhusu Sisi', ha: 'Game da Mu', yo: 'Nípa Wa', zu: 'Mayelana Nathi', am: 'ስለ እኛ', af: 'Oor Ons' }],
        ['Why Choose Us', { es: '¿Por Qué Elegirnos?', fr: 'Pourquoi Nous Choisir ?', de: 'Warum Wir?', ar: 'لماذا تختارنا؟', sw: 'Kwa Nini Sisi?', ha: 'Me Ya Sa Mu?', yo: 'Kí Nìdí Wa?', zu: 'Kungani Thina?', am: 'ለምን እኛን?', af: 'Waarom Ons?' }],
        ['Dogs', { es: 'Perros', fr: 'Chiens', de: 'Hunde', ar: 'الكلاب', sw: 'Mbwa', ha: 'Karnuka', yo: 'Àwọn Ajá', zu: 'Izinja', am: 'ውሾች', af: 'Honde' }],
        ['Map', { es: 'Mapa', fr: 'Carte', de: 'Karte', ar: 'الخريطة', sw: 'Ramani', ha: 'Taswira', yo: 'Mápù', zu: 'Imephu', am: 'ካርታ', af: 'Kaart' }],
        ['Log In', { es: 'Iniciar Sesión', fr: 'Connexion', de: 'Anmelden', ar: 'تسجيل الدخول', sw: 'Ingia', ha: 'Shiga', yo: 'Wọlé', zu: 'Ngena', am: 'ግባ', af: 'Teken In' }],
        ['Create Account', { es: 'Crear Cuenta', fr: 'Créer un Compte', de: 'Konto Erstellen', ar: 'إنشاء حساب', sw: 'Fungua Akaunti', ha: 'Buɗe Asusu', yo: 'Ṣẹ̀dá Àkọọ́lẹ̀', zu: 'Dala I-akhawunti', am: 'መለያ ፍጠር', af: 'Skep Rekening' }],
        ['Sign Out', { es: 'Cerrar Sesión', fr: 'Déconnexion', de: 'Abmelden', ar: 'تسجيل الخروج', sw: 'Toka', ha: 'Fita', yo: 'Jáde', zu: 'Phuma', am: 'ውጣ', af: 'Teken Uit' }],
        ['Logout', { es: 'Cerrar Sesión', fr: 'Déconnexion', de: 'Abmelden', ar: 'تسجيل الخروج', sw: 'Toka', ha: 'Fita', yo: 'Jáde', zu: 'Phuma', am: 'ውጣ', af: 'Teken Uit' }],
        ['Adopter Dashboard', { es: 'Panel de Adoptante', fr: 'Espace Adoptant', de: 'Adoptanten-Dashboard', ar: 'لوحة المتبني', sw: 'Dashibodi ya Mlezi', ha: 'Allon Mai Riko', yo: 'Pátákò Olùgbà', zu: 'Ideshibhodi Yomthathi', am: 'የአሳዳጊ ዳሽቦርድ', af: 'Aannemer-Paneel' }],
        ['Provider Portal', { es: 'Portal del Refugio', fr: 'Portail Refuge', de: 'Anbieter-Portal', ar: 'بوابة الموفر', sw: 'Lango la Mtoa Huduma', ha: 'Shafin Mai Bayarwa', yo: 'Ẹnu-ọ̀nà Olùpèsè', zu: 'Ingosi Yomhlinzeki', am: 'የአቅራቢ ፖርታል', af: 'Verskaffer-Portaal' }],
        ['Admin Panel', { es: 'Panel de Admin', fr: 'Panneau Admin', de: 'Admin-Bereich', ar: 'لوحة الإدارة', sw: 'Jopo la Msimamizi', ha: 'Shafin Gudanarwa', yo: 'Àtẹ Alákòóso', zu: 'Iphaneli Yomlawuli', am: 'የአስተዳዳሪ ፓነል', af: 'Admin-Paneel' }],

        // Welcome Hero & Sections
        ['Ethical Canine Rehoming Sanctuary', { es: 'Santuario de Reubicación Canina', fr: 'Sanctuaire Éthique de Réadoption Canine', de: 'Ethisches Hundevermittlungs-Zentrum', ar: 'ملاذ آمن لإعادة توطين الكلاب', sw: 'Kimbilio Maalum la Kupokea Mbwa', ha: 'Wurin Samar da Sabon Gida ga Karnuka', yo: 'Ibi Ààbò fún Àwọn Ajá', zu: 'Indawo Yokuhlenga Izinja', am: 'የውሾች ማሳደጊያ እና መርጃ ማዕከል', af: 'Toegewyde Honde Hertoewysingsentrum' }],
        ['WE CARE OF YOUR', { es: 'CUIDAMOS DE TUS', fr: 'NOUS PRENONS SOIN DE', de: 'WIR KÜMMERN UNS UM IHRE', ar: 'نهتم برعاية', sw: 'TUNATUNZA KWA UPENDO', ha: 'MUNA KULA DA', yo: 'A ṢE ITỌ́JÚ', zu: 'SINAKEKELA', am: 'ለተወዳጅ ውሾችዎ', af: 'ONS SORG VIR JOU' }],
        ['BELOVED PAWS', { es: 'QUERIDAS PATAS', fr: 'VOS COMPAGNONS', de: 'GELIEBTEN PFOTEN', ar: 'أصدقائك الأوفياء', sw: 'MIGUU YA MBWA WAKO', ha: 'MASOYAN KARNUKANKU', yo: 'ÀWỌN AJÁ RẸ TÍ O FẸ́RÀN', zu: 'IZINJA ZAKHO EZITHANDEKAYO', am: 'ልዩ እንክብካቤ እናደርጋለን', af: 'GELIEFDE POOTJIES' }],
        ['Compassionate, verified dog rehoming tailored to ensure furry companions receive the love, attention, and lifelong care they need to thrive.', { es: 'Reubicación canina compasiva y verificada para que cada perro encuentre un hogar amoroso y permanente.', fr: 'Une réadoption canine bienveillante et vérifiée pour offrir à chaque chien un foyer aimant pour la vie.', de: 'Einfühlsame, geprüfte Hundevermittlung für ein liebevolles und sicheres Zuhause fürs Leben.', ar: 'خدمة موثوقة بروح إنسانية لتأمين منازل دافئة ومحبة لكل كلب يستحق الرعاية مدى الحياة.', sw: 'Huduma salama na ya huruma ya kuwatafutia mbwa makao mapya yenye upendo na matunzo ya kudumu.', ha: 'Kula da karnuka cikin tausayi da aminci domin samar musu da sabon gida mai cike da so da kauna.', yo: 'Ìtọ́jú pẹ̀lú ìfẹ́ àti ààbò fún àwọn ajá láti rí ilé tuntun tí ó kún fún ìdùnnú àti alaafia.', zu: 'Ukusiza izinja ukuthola amakhaya anothando nokunakekelwa okufanele impilo yazo yonke.', am: 'ውሾች አፍቃሪ እና ደህንነቱ የተጠበቀ አዲስ ቤት እንዲያገኙ የሚያስችል አስተማማኝ አገልግሎት።', af: 'Deernisvolle, geverifieerde honde-hertoewysing om te verseker dat elke hond \'n liefdevolle ewige tuiste kry.' }],
        ['Adopt Dog', { es: 'Adoptar Perro', fr: 'Adopter un Chien', de: 'Hund Adoptieren', ar: 'تبنّ كلباً', sw: 'Chukua Mbwa', ha: 'Dauki Kare', yo: 'Gbà Ajá Sílé', zu: 'Thatha Inja', am: 'ውሻ ያሳድጉ', af: 'Neem Hond Aan' }],
        ['About Goldendoodle Platform', { es: 'Sobre la Plataforma Goldendoodle', fr: 'À Propos de Goldendoodle', de: 'Über die Plattform Goldendoodle', ar: 'عن منصة جولدن دودل', sw: 'Kuhusu Jukwaa la Goldendoodle', ha: 'Game da Goldendoodle', yo: 'Nípa Pẹpẹ Goldendoodle', zu: 'Mayelana NeGoldendoodle', am: 'ስለ ጎልደንዱድል', af: 'Oor Goldendoodle' }],
        ['Built Solely For Dogs. Powered By Loving Families.', { es: 'Creado Solo Para Perros. Impulsado Por Familias Amorosas.', fr: 'Conçu Uniquement Pour les Chiens. Porté Par des Familles Aimantes.', de: 'Nur Für Hunde Gebaut. Von Liebevollen Familien Getragen.', ar: 'مبني للكلاب فقط. بدعم من العائلات المحبة.', sw: 'Imejengwa Kwa Ajili ya Mbwa Pekee. Inaendeshwa na Familia Zenye Upendo.', ha: 'An Gina Shi Don Karnuka Kawai. Iyali Masu Kauna Ne Suka Tallafa.', yo: 'A Kọ́ Ọ Fún Àwọn Ajá Nìkan. Àwọn Ìdílé Onífẹ̀ẹ́ Ló Ń Ṣàtìlẹyìn.', zu: 'Yakhelwe Izinja Kuphela. Isekelwa Yimindeni Enothando.', am: 'ለውሾች ብቻ የተሰራ። በአፍቃሪ ቤተሰቦች የሚደገፍ።', af: 'Uitsluitlik Vir Honde Gebou. Aangedryf Deur Liefdevolle Gesinne.' }],
        ['Our Purpose:', { es: 'Nuestro Propósito:', fr: 'Notre Mission :', de: 'Unser Ziel:', ar: 'هدفنا:', sw: 'Kusudi Letu:', ha: 'Manufarmu:', yo: 'Ète Wa:', zu: 'Inhloso Yethu:', am: 'ዓላማችን:', af: 'Ons Doel:' }],
        ['Traditional pet classifieds are full of scams and irresponsible breeders. Goldendoodle was founded as a safe, ethical rehoming sanctuary dedicated exclusively to canines.', { es: 'Los anuncios tradicionales están llenos de estafas. Goldendoodle nació como un santuario seguro y ético dedicado exclusivamente a los perros.', fr: 'Les petites annonces classiques regorgent d\'arnaques. Goldendoodle a été fondé comme un sanctuaire sûr et éthique dédié exclusivement aux chiens.', de: 'Herkömmliche Tieranzeigen bergen viele Risiken. Goldendoodle wurde als sicheres, ethisches Vermittlungszentrum nur für Hunde gegründet.', ar: 'تنتشر الإعلانات غير الموثوقة للحيوانات، ولذلك أُنشئت منصة جولدن دودل كملاذ آمن وموثوق للكلاب فقط.', sw: 'Matangazo ya kawaida yamejaa ulaghai. Goldendoodle ilianzishwa kama kimbilio salama la kimaadili kwa mbwa pekee.', ha: 'Tallace-tallacen dabbobi na yau da kullun suna cike da yaudara. An kafa Goldendoodle a matsayin wuri mai aminci na karnuka kawai.', yo: 'Ìpolówó ẹranko lásán kún fún jìbìtì. A dá Goldendoodle sílẹ̀ gẹ́gẹ́ bí ibi ààbò tó dájú fún àwọn ajá nìkan.', zu: 'Izikhangiso ezijwayelekile zinezinkinga. I-Goldendoodle yasungulwa njengendawo ephephile yezinja kuphela.', am: 'የተለመዱ ማስታወቂያዎች በማጭበርበር የተሞሉ ናቸው። ጎልደንዱድል ለውሾች ብቻ የተዘጋጀ አስተማማኝ መድረክ ነው።', af: 'Tradisionele troeteldieradvertensies is vol bedrog. Goldendoodle is gestig as \'n veilige, etiese hawe uitsluitlik vir honde.' }],
        ['Direct Home Transition:', { es: 'Transición Directa de Hogar:', fr: 'Transition Directe de Foyer :', de: 'Direkter Heimwechsel:', ar: 'انتقال مباشر للمنزل:', sw: 'Mpito wa Moja kwa Moja wa Nyumbani:', ha: 'Canjin Gida Kai Tsaye:', yo: 'Ìyípadà Ilé Tààrà:', zu: 'Ukushintsha Ikhaya Ngokuqondile:', am: 'ቀጥተኛ የቤት ሽግግር:', af: 'Direkte Huisoorgang:' }],
        ['Dogs remain comfortably in their existing homes or foster shelters while we thoroughly vet compassionate adopters. Zero shelter stress.', { es: 'Los perros permanecen cómodamente en sus hogares o refugios temporales mientras evaluamos a los adoptantes. Cero estrés.', fr: 'Les chiens restent confortablement dans leur foyer actuel ou famille d\'accueil pendant que nous vérifions les adoptants. Zéro stress.', de: 'Hunde bleiben entspannt in ihrem gewohnten Umfeld, während wir geeignete Adoptanten sorgfältig prüfen.', ar: 'تبقى الكلاب مرتاحة في منازلها أو دور الرعاية المؤقتة أثناء تدقيق طلبات المتبنين دون أي توتر.', sw: 'Mbwa hubaki kwa amani katika nyumba zao za sasa au vituo vya kulelea wakati tunapokagua walezi wapya.', ha: 'Karnuka suna zama cikin kwanciyar hankali a gidajensu yayin da muke tantance masu riko.', yo: 'Àwọn ajá ń dúró nílé wọn tàbí ibi ìtọ́jú ní ìfọ̀kànbalẹ̀ nígbà tí a ń ṣàyẹ̀wò olùgbà.', zu: 'Izinja zihlala ngokunethezeka emakhaya azo ngenkathi sihlola abathathi abasha ngokucophelela.', am: 'ውሾች አዲስ ቤተሰብ እስኪመረጥ ድረስ ባሉበት ቦታ በምቾት ይቆያሉ።', af: 'Honde bly gemaklik in hul huidige huise terwyl ons deernisvolle aannemers deeglik keur.' }],
        ['Lifelong Commitment:', { es: 'Compromiso de Por Vida:', fr: 'Engagement à Vie :', de: 'Lebenslange Verantwortung:', ar: 'التزام مدى الحياة:', sw: 'Ahadi ya Maisha:', ha: 'Alkawarin Rayuwa:', yo: 'Ìfaramọ́ Ọjọ́ Ayé:', zu: 'Ukuzibophezela Impilo Yonke:', am: 'የዕድሜ ልክ ቃል ኪዳን:', af: 'Lewenslange Toewyding:' }],
        ['Every placement includes identity checks, medical records, and continuous behavioral transition advice.', { es: 'Cada adopción incluye verificación de identidad, historial médico y asesoría continua de adaptación.', fr: 'Chaque placement inclut vérification d\'identité, dossier médical et suivi comportemental continu.', de: 'Jede Vermittlung umfasst Identitätsprüfung, Gesundheitsakten und laufende Verhaltensberatung.', ar: 'تشمل كل عملية تبني التحقق من الهوية والسجلات الطبية ومتابعة مستمرة لسلوك الكلب.', sw: 'Kila uasili unajumuisha ukaguzi wa utambulisho, rekodi za matibabu, na ushauri wa tabia.', ha: 'Kowane riko ya kunshi tantance suna, bayanan lafiya, da shawarwari.', yo: 'Ìgbà-sílé kọ̀ọ̀kan ní àyẹ̀wò ìdánimọ̀, ìwé ìlera, àti ìmọ̀ràn ìtọ́jú.', zu: 'Ukuthathwa ngakunye kuhlanganisa ukuhlolwa kobunikazi, amarekhodi ezempilo nezeluleko.', am: 'እያንዳንዱ ጉዲፈቻ የማንነት ማረጋገጫ፣ የሕክምና መዝገብ እና ቀጣይ ምክር ያካትታል።', af: 'Elke plasing sluit identiteitskontroles, mediese rekords en deurlopende gedragsadvies in.' }],
        ['Dogs Rehomed', { es: 'Perros Reubicados', fr: 'Chiens Réadoptés', de: 'Vermittelte Hunde', ar: 'الكلاب الموطّنة', sw: 'Mbwa Waliopata Makao', ha: 'Karnukan da Aka Ba Gida', yo: 'Àwọn Ajá Tí Ó Rí Ilé', zu: 'Izinja Ezithole Amakhaya', am: 'ቤት ያገኙ ውሾች', af: 'Honde Hervestig' }],
        ['Forever Matches', { es: 'Adopciones Exitosas', fr: 'Adoptions Réussies', de: 'Erfolgsquote', ar: 'نسبة النجاح', sw: 'Mafanikio ya Kudumu', ha: 'Nasarar Daidaito', yo: 'Àṣeyọrí Ìbámu', zu: 'Ukulingana Kwaphakade', am: 'የተሳኩ ጉዲፈቻዎች', af: 'Sukseskoers' }],
        ['Dogs Waiting', { es: 'Perros Esperando', fr: 'Chiens en Attente', de: 'Wartende Hunde', ar: 'كلاب بالانتظار', sw: 'Mbwa Wanaosubiri', ha: 'Karnuka Masu Jira', yo: 'Àwọn Ajá Tí Wọ́n Ń Retí', zu: 'Izinja Ezilindile', am: 'በመጠባበቅ ላይ ያሉ ውሾች', af: 'Wagtende Honde' }],
        ['Registered Users', { es: 'Usuarios Registrados', fr: 'Utilisateurs Inscrits', de: 'Registrierte Nutzer', ar: 'المستخدمون المسجلون', sw: 'Watumiaji Waliosajiliwa', ha: 'Masu Amfani', yo: 'Àwọn Olùmúlò', zu: 'Abasebenzisi Ababhalisiwe', am: 'የተመዘገቡ ተጠቃሚዎች', af: 'Geregistreerde Gebruikers' }],
        ['Safe Home Visits', { es: 'Visitas Seguras al Hogar', fr: 'Visites Sécurisées à Domicile', de: 'Sichere Hausbesuche', ar: 'زيارات منزلية آمنة', sw: 'Ziara Salama za Nyumbani', ha: 'Ziyarar Gida Mai Aminci', yo: 'Àbẹ̀wò Ilé Tó Dájú', zu: 'Ukuvakasha Emakhaya Okuphephile', am: 'ደህንነቱ የተጠበቀ የቤት ጉብኝት', af: 'Veilige Huisbesoeke' }],
        ['Pre-adoption questionnaires guarantee safe living environments.', { es: 'Los cuestionarios previos garantizan un entorno seguro para vivir.', fr: 'Les questionnaires préalables garantissent un environnement de vie sûr.', de: 'Fragebögen vor der Adoption gewährleisten sichere Lebensbedingungen.', ar: 'تضمن استبيانات ما قبل التبني بيئة معيشية آمنة لكل كلب.', sw: 'Hojaji za kabla ya uasili zinahakikisha mazingira salama ya kuishi.', ha: 'Tambayoyin kafin riko suna tabbatar da kyakkyawan muhalli.', yo: 'Àwọn ìbéèrè ṣáájú ìgbà-sílé ń rí i pé ilé náà dára.', zu: 'Imibuzo yangaphambi kokuthatha iqinisekisa indawo yokuhlala ephephile.', am: 'ከጉዲፈቻ በፊት የሚሞሉ መጠይቆች ደህንነቱ የተጠበቀ አካባቢን ያረጋግጣሉ።', af: 'Voor-aannemingsvraelyste waarborg veilige leefomgewings.' }],
        ['Veterinary Certified', { es: 'Certificado Veterinario', fr: 'Certifié Vétérinaire', de: 'Tierärztlich Geprüft', ar: 'شهادة بيطرية موثقة', sw: 'Imethibitishwa na Daktari', ha: 'Likitocin Dabbobi Sun Tabbatar', yo: 'Ìjẹ́rìí Dókítà Ẹranko', zu: 'Kuqinisekiswe Udokotela Wezilwane', am: 'በእንስሳት ሐኪም የተረጋገጠ', af: 'Veearts Gesertifiseer' }],
        ['Microchipped, vaccinated, and health-screened canine profiles.', { es: 'Perfiles caninos con microchip, vacunas y revisión médica completa.', fr: 'Profils canins pucés, vaccinés et examinés par un vétérinaire.', de: 'Gechipte, geimpfte und tierärztlich untersuchte Hundeprofile.', ar: 'ملفات طبية موثقة تشمل الشريحة الإلكترونية والتطعيمات والفحص الصحي.', sw: 'Mbwa waliowekewa microchip, chanjo na uchunguzi wa afya.', ha: 'Karnukan da ke da rigakafi da cikakken binciken lafiya.', yo: 'Àwọn ajá tó gba abẹ́rẹ́ àjẹsára àti àyẹ̀wò ìlera.', zu: 'Izinja ezine-microchip, ezigonyiwe futhi ezihlolwe impilo.', am: 'ማይክሮቺፕ፣ ክትባት እና የጤና ምርመራ ያላቸው ውሾች።', af: 'Honde met mikroskyfies, entings en volledige gesondheidsondersoeke.' }],
        ['Zero Puppy-Mill Guarantee', { es: 'Garantía Cero Criaderos Irresponsables', fr: 'Garantie Zéro Élevage Intensif', de: 'Keine Massenzucht-Garantie', ar: 'ضمان خالٍ من التربية التجارية', sw: 'Hakuna Uuzaji wa Kibiashara', ha: 'Babu Cinikin Karnuka', yo: 'Kò Sí Ọjà Ajá Aláìbìkítà', zu: 'Akukho Ukuhweba Ngezinja', am: 'ከንግድ ማራቢያ ነጻ የሆነ ዋስትና', af: 'Geen Troeteldierfabriek-Waarborg' }],
        ['Every dog is verified through documented shelter or private owner cases.', { es: 'Cada perro está verificado con documentación de refugio o dueño particular.', fr: 'Chaque chien est vérifié via des dossiers documentés de refuges ou propriétaires.', de: 'Jeder Hund ist über dokumentierte Tierheim- oder Privatnachweise verifiziert.', ar: 'يتم التحقق من كل كلب عبر سجلات رسمية من الملاجئ أو الملاك.', sw: 'Kila mbwa amethibitishwa kupitia kituo au mmiliki halisi.', ha: 'Ana tabbatar da kowane kare ta hanyar takaddun shaida.', yo: 'A ṣàyẹ̀wò gbogbo ajá nípasẹ̀ ìwé-àṣẹ ibi ìtọ́jú tàbí oní-ajá.', zu: 'Inja ngayinye iqinisekiswa ngemibhalo esemthethweni.', am: 'እያንዳንዱ ውሻ በተረጋገጠ መጠለያ ወይም ባለቤት ሰነድ የተረጋገጠ ነው።', af: 'Elke hond word geverifieer deur gedokumenteerde skuilings of eienaars.' }],
        ['WHY', { es: '¿POR QUÉ', fr: 'POURQUOI', de: 'WARUM', ar: 'لماذا', sw: 'KWA NINI', ha: 'ME YA SA', yo: 'KÍ NÌDÍ', zu: 'KUNGANI', am: 'ለምን', af: 'WAAROM' }],
        ['CHOOSE US?', { es: 'ELEGIRNOS?', fr: 'NOUS CHOISIR ?', de: 'UNS WÄHLEN?', ar: 'تختارنا؟', sw: 'UTUCHAGUE SISI?', ha: 'ZA KU ZABE MU?', yo: 'O FI YÀN WÁ?', zu: 'UKHETHA THINA?', am: 'እኛን መረጡ?', af: 'ONS KIES?' }],
        ['Complete Health & Vaccination Verifications', { es: 'Verificación Completa de Salud y Vacunas', fr: 'Vérification Complète Santé & Vaccins', de: 'Vollständige Gesundheits- & Impfprüfung', ar: 'فحوصات صحية وتطعيمات كاملة', sw: 'Uhakiki Kamili wa Afya na Chanjo', ha: 'Cikakken Binciken Lafiya da Rigakafi', yo: 'Àyẹ̀wò Ìlera àti Abẹ́rẹ́ Àjẹsára Kíkún', zu: 'Ukuhlolwa Okugcwele Kwempilo Nemijovo', am: 'ሙሉ የጤና እና የክትባት ማረጋገጫ', af: 'Volledige Gesondheid & Inentingsverifikasie' }],
        ['Each dog listing includes verified veterinary checks, rabies & core shots, microchipping records, and neuter/spay status.', { es: 'Cada perfil incluye revisiones veterinarias, vacunas antirrábicas y básicas, microchip y esterilización.', fr: 'Chaque fiche inclut contrôles vétérinaires, vaccins essentiels, puce électronique et stérilisation.', de: 'Jeder Eintrag enthält Tierarztchecks, Impfungen, Chip-Daten und Kastrationsstatus.', ar: 'يتضمن كل ملف فحوصات بيطرية موثقة وتطعيمات كاملة وسجل الشريحة وحالة التعقيم.', sw: 'Kila tangazo lina uchunguzi wa daktari, chanjo zote na taarifa za microchip.', ha: 'Kowane bayani yana da binciken likita da dukkan alluran rigakafi.', yo: 'Àkọsílẹ̀ ajá kọ̀ọ̀kan ní àyẹ̀wò dókítà àti àwọn abẹ́rẹ́ pàtàkì.', zu: 'Uhlu ngalunye lunemibiko kadokotela wezilwane nemijovo.', am: 'እያንዳንዱ መዝገብ የእንስሳት ሐኪም ምርመራ፣ ክትባት እና ማይክሮቺፕ ያካትታል።', af: 'Elke lys sluit veeartskontroles, entstowwe, mikroskyfies en sterilisasiestatuus in.' }],
        ['Strict Safe Screening for Adopters & Providers', { es: 'Control Estricto Para Adoptantes y Refugios', fr: 'Sélection Stricte des Adoptants & Refuges', de: 'Strenge Prüfung für Adoptanten & Anbieter', ar: 'فحص صارم للمتبنين والموفرين', sw: 'Uchunguzi Mkali wa Walezi na Watoa Huduma', ha: 'Tantancewa Mai Tsauri ga Masu Riko', yo: 'Àyẹ̀wò Tòótọ́ fún Olùgbà àti Olùpèsè', zu: 'Ukuhlolwa Okuqinile Kwabathathi Nabahlinzeki', am: 'ጥብቅ የአሳዳጊዎች እና አቅራቢዎች ማጣሪያ', af: 'Streng Sifting Vir Aannemers & Verskaffers' }],
        ['Both dog providers and adopters pass identity verification. No anonymous buyers or commercial pet brokers.', { es: 'Tanto proveedores como adoptantes verifican su identidad. Sin compradores anónimos ni intermediarios.', fr: 'Refuges et adoptants passent une vérification d\'identité. Aucun acheteur anonyme ni courtier.', de: 'Sowohl Anbieter als auch Adoptanten werden identitätsgeprüft. Keine anonymen Händler.', ar: 'يمر كل من الموفرين والمتبنين بالتحقق من الهوية، ولا يُسمح بالوسطاء التجاريين.', sw: 'Watoa huduma na walezi hupitia uhakiki wa utambulisho.', ha: 'Duk masu bayarwa da masu riko suna wuce tantancewa.', yo: 'Olùpèsè àti olùgbà máa ń kọjá àyẹ̀wò ìdánimọ̀.', zu: 'Abahlinzeki nabathathi bayahlolwa ngobunikazi.', am: 'አቅራቢዎችም ሆኑ አሳዳጊዎች የማንነት ማረጋገጫ ያልፋሉ።', af: 'Beide verskaffers en aannemers ondergaan identiteitsverifikasie.' }],
        ['Transparent Temperament & Energy Profiling', { es: 'Perfil Transparente de Temperamento y Energía', fr: 'Profil Transparent du Tempérament & Énergie', de: 'Transparentes Wesens- & Energieprofil', ar: 'وصف شفاف للطباع ومستوى النشاط', sw: 'Maelezo ya Wazi ya Tabia na Nguvu', ha: 'Bayani a Filin Dabi\'a da Kuzari', yo: 'Àlàyé Tó Yé Koro Nípa Ìwà Ajá', zu: 'Umlando Ocacile Womuzwa Namandla', am: 'ግልጽ የባሕርይ እና የንቃት መገለጫ', af: 'Deursigtige Temperament & Energieprofiel' }],
        ['Know in advance how each dog behaves with kids, cats, and other dogs, plus their energy level and training.', { es: 'Conoce de antemano cómo se comporta cada perro con niños, gatos y otros perros, además de su entrenamiento.', fr: 'Découvrez à l\'avance le comportement de chaque chien avec les enfants, chats et autres chiens.', de: 'Erfahren Sie vorab, wie sich jeder Hund mit Kindern, Katzen und anderen Hunden versteht.', ar: 'اعرف مسبقاً كيف يتصرف الكلب مع الأطفال والحيوانات الأخرى ومستوى تدريبه.', sw: 'Jua mapema tabia ya kila mbwa kwa watoto, paka na mbwa wengine.', ha: 'San yadda kowane kare yake da yara da sauran dabbobi tun gaba.', yo: 'Mọ̀ tẹ́lẹ̀ bí ajá kọ̀ọ̀kan ṣe ń hùwà sí ọmọdé àti ẹranko míì.', zu: 'Yazi kusengaphambili ukuthi inja iziphatha kanjani nezingane nezinye izilwane.', am: 'ውሻው ከልጆችና ከሌሎች እንስሳት ጋር እንዴት እንደሚስማማ አስቀድመው ይወቁ።', af: 'Weet vooraf hoe elke hond met kinders, katte en ander honde oor die weg kom.' }],
        ['Interactive Geographic Map for Easy Meet-ups', { es: 'Mapa Geográfico Interactivo Para Encuentros', fr: 'Carte Interactive Pour des Rencontres Faciles', de: 'Interaktive Karte für Einfache Treffen', ar: 'خريطة تفاعلية لسهولة اللقاءات', sw: 'Ramani Shirikishi kwa Mikutano Rahisi', ha: 'Taswira ta Wuri Don Haɗuwa Cikin Sauƙi', yo: 'Mápù Ìbánisọ̀rọ̀ fún Ìpàdé Tó Rọrùn', zu: 'Imephu Esebenzisanayo Yokuhlangana Kalula', am: 'ለቀላል መገናኛ በይነተገናኝ ካርታ', af: 'Interaktiewe Geografiese Kaart Vir Ontmoetings' }],
        ['Find dogs nearby, view pins on our interactive map, and schedule convenient local meet-and-greets.', { es: 'Encuentra perros cercanos, explora pines en nuestro mapa interactivo y coordina visitas locales.', fr: 'Trouvez des chiens près de chez vous sur notre carte interactive et planifiez des rencontres.', de: 'Finden Sie Hunde in Ihrer Nähe auf unserer interaktiven Karte und vereinbaren Sie Treffen.', ar: 'ابحث عن الكلاب القريبة منك على الخريطة التفاعلية ورتّب لقاءً محلياً.', sw: 'Pata mbwa walio karibu kwenye ramani na upange kukutana.', ha: 'Nemo karnuka kusa da kai akan taswira.', yo: 'Wá àwọn ajá nítòsí rẹ lórí mápù wa.', zu: 'Thola izinja eziseduze kumephu yethu.', am: 'በአቅራቢያዎ ያሉ ውሾችን በካርታው ላይ በቀላሉ ያግኙ።', af: 'Vind honde naby jou op ons interaktiewe kaart en reël ontmoetings.' }],
        ['Direct Rehoming Support Line', { es: 'Línea Directa de Apoyo a la Adopción', fr: 'Ligne Directe d\'Accompagnement', de: 'Direkte Vermittlungs-Unterstützung', ar: 'دعم مباشر طوال رحلة التبني', sw: 'Msaada wa Moja kwa Moja wa Uasili', ha: 'Tallafin Riko Kai Tsaye', yo: 'Ìtìlẹyìn Tààrà fún Ìgbà-sílé', zu: 'Umugqa Oqondile Wokusekela', am: 'ቀጥተኛ የጉዲፈቻ ድጋፍ መስመር', af: 'Direkte Hertoewysings-Ondersteuningslyn' }],
        ['Our canine care specialists assist you with transition advice before, during, and after adoption.', { es: 'Nuestros especialistas te acompañan antes, durante y después de la adopción.', fr: 'Nos spécialistes vous accompagnent avant, pendant et après l\'adoption.', de: 'Unsere Spezialisten beraten Sie vor, während und nach der Adoption.', ar: 'يساعدك خبراؤنا بنصائح العناية قبل التبني وأثناءه وبعده.', sw: 'Wataalamu wetu hukusaidia kabla, wakati na baada ya uasili.', ha: 'Kwararrunmu za su taimake ka kafin da bayan riko.', yo: 'Àwọn amòye wa máa ràn ẹ́ lọ́wọ́ ṣáájú àti lẹ́yìn ìgbà-sílé.', zu: 'Ochwepheshe bethu bayakusiza ngaphambi nangemva kokuthatha inja.', am: 'ባለሙያዎቻችን ከጉዲፈቻ በፊት እና በኋላ ይረዱዎታል።', af: 'Ons spesialiste help jou voor, tydens en ná aanneming.' }],

        // Dogs & Map Sections
        ['Available For Rehoming', { es: 'Disponibles Para Adopción', fr: 'Disponibles à l\'Adoption', de: 'Zur Vermittlung Verfügbar', ar: 'متاحة للتبني', sw: 'Wanapatikana kwa Uasili', ha: 'Masu Samuwa Don Riko', yo: 'Wà Fún Ìgbà-sílé', zu: 'Bayatholakala', am: 'ለጉዲፈቻ የተዘጋጁ', af: 'Beskikbaar Vir Aanneming' }],
        ['Dogs Seeking Loving Families', { es: 'Perros Buscando Familias Amorosas', fr: 'Des Chiens en Quête d\'un Foyer Aimant', de: 'Hunde Suchen Liebevolle Familien', ar: 'كلاب تبحث عن عائلات محبة', sw: 'Mbwa Wanaotafuta Familia Zenye Upendo', ha: 'Karnuka Masu Neman Iyali Masu Kauna', yo: 'Àwọn Ajá Tí Ń Wá Ìdílé Onífẹ̀ẹ́', zu: 'Izinja Ezifuna Imindeni Enothando', am: 'አፍቃሪ ቤተሰብ የሚፈልጉ ውሾች', af: 'Honde Op Soek Na Liefdevolle Gesinne' }],
        ['All Dogs', { es: 'Todos los Perros', fr: 'Tous les Chiens', de: 'Alle Hunde', ar: 'جميع الكلاب', sw: 'Mbwa Wote', ha: 'Duk Karnuka', yo: 'Gbogbo Ajá', zu: 'Zonke Izinja', am: 'ሁሉም ውሾች', af: 'Alle Honde' }],
        ['Puppies', { es: 'Cachorros', fr: 'Chiots', de: 'Welpen', ar: 'جراء', sw: 'Watoto wa Mbwa', ha: 'Kananan Karnuka', yo: 'Àwọn Ọmọ Ajá', zu: 'Imidlwane', am: 'ቡችሎች', af: 'Hondjies' }],
        ['Young (1-3 yrs)', { es: 'Jóvenes (1-3 años)', fr: 'Jeunes (1-3 ans)', de: 'Jung (1-3 Jahre)', ar: 'صغار (1-3 سنوات)', sw: 'Vijana (Miaka 1-3)', ha: 'Matasa (Shekara 1-3)', yo: 'Ọ̀dọ́ (Ọdún 1-3)', zu: 'Ezincane (Iminyaka 1-3)', am: 'ወጣት (1-3 ዓመት)', af: 'Jong (1-3 jaar)' }],
        ['Adults (3+ yrs)', { es: 'Adultos (3+ años)', fr: 'Adultes (3+ ans)', de: 'Erwachsen (3+ Jahre)', ar: 'بالغون (3+ سنوات)', sw: 'Watu Wazima (3+)', ha: 'Manya (3+)', yo: 'Àgbà (Ọdún 3+)', zu: 'Ezindala (3+)', am: 'አዋቂ (3+ ዓመት)', af: 'Volwassenes (3+ jaar)' }],
        ['Search dogs by name, breed, or city...', { es: 'Buscar perros por nombre, raza o ciudad...', fr: 'Rechercher par nom, race ou ville...', de: 'Nach Name, Rasse oder Stadt suchen...', ar: 'ابحث بالاسم أو السلالة أو المدينة...', sw: 'Tafuta mbwa kwa jina, aina, au mji...', ha: 'Nemo kare ta suna ko gari...', yo: 'Wá ajá nípa orúkọ tàbí ìlú...', zu: 'Sesha izinja ngegama noma idolobha...', am: 'ውሾችን በስም ወይም በከተማ ይፈልጉ...', af: 'Soek honde volgens naam, ras of stad...' }],
        ['Search by name, breed, city...', { es: 'Buscar por nombre, raza, ciudad...', fr: 'Rechercher par nom, race, ville...', de: 'Nach Name, Rasse, Stadt suchen...', ar: 'ابحث بالاسم أو السلالة أو المدينة...', sw: 'Tafuta kwa jina, aina, mji...', ha: 'Nema da suna, iri, gari...', yo: 'Wá nípa orúkọ, ìran, ìlú...', zu: 'Sesha ngegama, uhlobo, idolobha...', am: 'በስም፣ ዝርያ፣ ከተማ ይፈልጉ...', af: 'Soek volgens naam, ras, stad...' }],
        ['Search map by dog, breed, neighborhood, city, or country...', { es: 'Buscar mapa por perro, raza, barrio, ciudad o país...', fr: 'Rechercher sur la carte par chien, race, quartier, ville ou pays...', de: 'Karte nach Hund, Rasse, Stadtteil, Stadt oder Land durchsuchen...', ar: 'ابحث في الخريطة بالكلب أو السلالة أو الحي أو المدينة أو البلد...', sw: 'Tafuta ramani kwa mbwa, aina, mtaa, mji au nchi...', ha: 'Nema a taswira da kare, gari ko ƙasa...', yo: 'Wá lórí mápù nípa ajá, ìlú tàbí orílẹ̀-èdè...', zu: 'Sesha kumephu ngenja, uhlobo, idolobha noma izwe...', am: 'በካርታ ላይ በውሻ፣ ዝርያ፣ ሰፈር ወይም ከተማ ይፈልጉ...', af: 'Soek kaart volgens hond, ras, buurt, stad of land...' }],
        ['Search', { es: 'Buscar', fr: 'Rechercher', de: 'Suchen', ar: 'بحث', sw: 'Tafuta', ha: 'Nema', yo: 'Wá', zu: 'Sesha', am: 'ፈልግ', af: 'Soek' }],
        ['Breed:', { es: 'Raza:', fr: 'Race :', de: 'Rasse:', ar: 'السلالة:', sw: 'Aina:', ha: 'Iri:', yo: 'Ìran:', zu: 'Uhlobo:', am: 'ዝርያ:', af: 'Ras:' }],
        ['Gender:', { es: 'Género:', fr: 'Sexe :', de: 'Geschlecht:', ar: 'الجنس:', sw: 'Jinsia:', ha: 'Jinsi:', yo: 'Akọ/Abo:', zu: 'Ubulili:', am: 'ጾታ:', af: 'Geslag:' }],
        ['Age:', { es: 'Edad:', fr: 'Âge :', de: 'Alter:', ar: 'العمر:', sw: 'Umri:', ha: 'Shekaru:', yo: 'Ọjọ́-orí:', zu: 'Iminyaka:', am: 'ዕድሜ:', af: 'Ouderdom:' }],
        ['Location:', { es: 'Ubicación:', fr: 'Lieu :', de: 'Standort:', ar: 'الموقع:', sw: 'Mahali:', ha: 'Wuri:', yo: 'Ibùgbé:', zu: 'Indawo:', am: 'ቦታ:', af: 'Ligging:' }],
        ['Male', { es: 'Macho', fr: 'Mâle', de: 'Männlich', ar: 'ذكر', sw: 'Dume', ha: 'Namiji', yo: 'Akọ', zu: 'Inja Enduna', am: 'ወንድ', af: 'Reun' }],
        ['Female', { es: 'Hembra', fr: 'Femelle', de: 'Weiblich', ar: 'أنثى', sw: 'Jike', ha: 'Tace', yo: 'Abo', zu: 'Inja Ensikazi', am: 'ሴት', af: 'Teef' }],
        ['View More', { es: 'Ver Más', fr: 'Voir Plus', de: 'Mehr Ansehen', ar: 'عرض المزيد', sw: 'Tazama Zaidi', ha: 'Duba Ƙari', yo: 'Wo Púpọ̀ Sí i', zu: 'Buka Okuningi', am: 'ተጨማሪ ይመልከቱ', af: 'Sien Meer' }],
        ['Adopt Me', { es: 'Adóptame', fr: 'Adoptez-Moi', de: 'Adoptiere Mich', ar: 'تبنّني', sw: 'Nichukue', ha: 'Rike Ni', yo: 'Gbà Mí', zu: 'Ngithathe', am: 'ይውሰዱኝ', af: 'Neem My Aan' }],
        ['No dogs currently available.', { es: 'No hay perros disponibles en este momento.', fr: 'Aucun chien disponible pour le moment.', de: 'Derzeit keine Hunde verfügbar.', ar: 'لا توجد كلاب متاحة حالياً.', sw: 'Hakuna mbwa wanaopatikana sasa.', ha: 'Babu karnuka a yanzu.', yo: 'Kò sí ajá lọ́wọ́lọ́wọ́.', zu: 'Azikho izinja ezitholakalayo njengamanje.', am: 'በአሁኑ ጊዜ ምንም ውሾች የሉም።', af: 'Geen honde tans beskikbaar nie.' }],
        ['No dogs are available right now.', { es: 'No hay perros disponibles ahora mismo.', fr: 'Aucun chien n\'est disponible pour le moment.', de: 'Momentan sind keine Hunde verfügbar.', ar: 'لا توجد كلاب متاحة الآن.', sw: 'Hakuna mbwa wanaopatikana kwa sasa.', ha: 'Babu karnuka a yanzu.', yo: 'Kò sí ajá tó wà lọ́wọ́lọ́wọ́.', zu: 'Azikho izinja ezitholakalayo manje.', am: 'አሁን ምንም ውሾች የሉም።', af: 'Geen honde is tans beskikbaar nie.' }],
        ['No dogs match your current search or filter.', { es: 'Ningún perro coincide con tu búsqueda.', fr: 'Aucun chien ne correspond à votre recherche.', de: 'Keine Hunde entsprechen Ihrer Suche.', ar: 'لا توجد كلاب تطابق بحثك.', sw: 'Hakuna mbwa wanaolingana na utafutaji wako.', ha: 'Babu kare da ya dace da bincikenka.', yo: 'Kò sí ajá tó bá àwárí rẹ mu.', zu: 'Azikho izinja ezifana nosesho lwakho.', am: 'ከፍለጋዎ ጋር የሚዛመድ ውሻ የለም።', af: 'Geen honde pas by jou soektog nie.' }],
        ['No dogs match your current search.', { es: 'Ningún perro coincide con tu búsqueda.', fr: 'Aucun chien ne correspond à votre recherche.', de: 'Keine Hunde entsprechen Ihrer Suche.', ar: 'لا توجد كلاب تطابق بحثك.', sw: 'Hakuna mbwa wanaolingana na utafutaji wako.', ha: 'Babu kare da ya dace da bincikenka.', yo: 'Kò sí ajá tó bá àwárí rẹ mu.', zu: 'Azikho izinja ezifana nosesho lwakho.', am: 'ከፍለጋዎ ጋር የሚዛመድ ውሻ የለም።', af: 'Geen honde pas by jou soektog nie.' }],
        ['Show All Dogs', { es: 'Mostrar Todos los Perros', fr: 'Afficher Tous les Chiens', de: 'Alle Hunde Zeigen', ar: 'عرض كل الكلاب', sw: 'Onyesha Mbwa Wote', ha: 'Nuna Duk Karnuka', yo: 'Fi Gbogbo Ajá Hàn', zu: 'Bonisa Zonke Izinja', am: 'ሁሉንም ውሾች አሳይ', af: 'Wys Alle Honde' }],
        ['Geographic Explorer · Live Sync', { es: 'Explorador Geográfico · Sincronización en Vivo', fr: 'Explorateur Géographique · Synchro Directe', de: 'Karten-Explorer · Live-Sync', ar: 'مستكشف الخريطة · تحديث مباشر', sw: 'Kichunguzi cha Ramani · Moja kwa Moja', ha: 'Taswira ta Wuri · Kai Tsaye', yo: 'Àwárí Mápù · Lójú-ẹsẹ̀', zu: 'Umhloli Wemephu · Ngokuqondile', am: 'የካርታ አሳሽ · ቀጥታ ማመሳሰል', af: 'Geografiese Verkenner · Regstreeks' }],
        ['Live Interactive Dog Map', { es: 'Mapa Interactivo de Perros en Vivo', fr: 'Carte Interactive des Chiens en Direct', de: 'Interaktive Live-Hundekarte', ar: 'خريطة الكلاب التفاعلية المباشرة', sw: 'Ramani Shirikishi ya Mbwa', ha: 'Taswirar Karnuka Kai Tsaye', yo: 'Mápù Ajá Lójú-ẹsẹ̀', zu: 'Imephu Yezinja Ephilayo', am: 'በይነተገናኝ የውሾች ካርታ', af: 'Regstreekse Interaktiewe Hondekaart' }],
        ['Locate real rehoming dogs across cities. Pins sync live from our database—click any pin for details and directions.', { es: 'Ubica perros reales en distintas ciudades. Haz clic en cualquier pin para ver detalles e indicaciones.', fr: 'Localisez les chiens à travers les villes. Cliquez sur un repère pour voir les détails et l\'itinéraire.', de: 'Finden Sie Hunde in verschiedenen Städten. Klicken Sie auf einen Pin für Details und Route.', ar: 'حدّد مواقع الكلاب في المدن المختلفة. انقر على أي علامة لعرض التفاصيل والاتجاهات.', sw: 'Tafuta mbwa katika miji mbalimbali. Bofya alama yoyote kwa maelezo.', ha: 'Nemo karnuka a birane daban-daban akan taswira.', yo: 'Wá àwọn ajá ní àwọn ìlú lórí mápù.', zu: 'Thola izinja emadolobheni ahlukene kumephu.', am: 'በተለያዩ ከተሞች ያሉ ውሾችን በካርታው ላይ ይመልከቱ።', af: 'Vind regte honde oor stede heen. Klik op enige speld vir besonderhede en aanwysings.' }],
        ['📍 Near Me', { es: '📍 Cerca de Mí', fr: '📍 Près de Moi', de: '📍 In Meiner Nähe', ar: '📍 بالقرب مني', sw: '📍 Karibu Nami', ha: '📍 Kusa Da Ni', yo: '📍 Nítòsí Mi', zu: '📍 Eduze Kwami', am: '📍 በአቅራቢያዬ', af: '📍 Naby My' }],
        ['Reset Map View', { es: 'Restablecer Vista del Mapa', fr: 'Réinitialiser la Carte', de: 'Kartenansicht Zurücksetzen', ar: 'إعادة ضبط الخريطة', sw: 'Weka Ramani Upya', ha: 'Sake Saita Taswira', yo: 'Tún Mápù Ṣe', zu: 'Setha Kabusha Imephu', am: 'ካርታውን ዳግም አስጀምር', af: 'Herstel Kaartaansig' }],
        ['Available Dog Pin', { es: 'Pin de Perro Disponible', fr: 'Repère Chien Disponible', de: 'Verfügbarer Hund', ar: 'موقع كلب متاح', sw: 'Alama ya Mbwa', ha: 'Alamar Kare', yo: 'Àmì Ajá', zu: 'Uphawu Lwenja', am: 'የውሻ መገኛ', af: 'Beskikbare Hond Speld' }],
        ['Verified Rescue Location', { es: 'Ubicación de Refugio Verificada', fr: 'Lieu de Refuge Vérifié', de: 'Geprüfter Standort', ar: 'موقع مأوى موثق', sw: 'Mahali Palipothibitishwa', ha: 'Wuri Mai Tabbaci', yo: 'Ibùgbé Tó Dájú', zu: 'Indawo Eqinisekisiwe', am: 'የተረጋገጠ ቦታ', af: 'Geverifieerde Skuiling Ligging' }],
        ['Map data sourced directly from database dogs. Click any marker to view dog or open directions in Google Maps.', { es: 'Datos del mapa sincronizados directamente con la base de datos. Haz clic en un marcador para ver al perro o abrir Google Maps.', fr: 'Données de la carte issues directement de la base de données. Cliquez sur un marqueur pour voir le chien ou Google Maps.', de: 'Kartendaten stammen direkt aus unserer Datenbank. Klicken Sie auf einen Pin für Details oder Google Maps.', ar: 'بيانات الخريطة متصلة مباشرة بقاعدة البيانات. انقر على أي علامة لعرض الكلب أو فتح خرائط جوجل.', sw: 'Data ya ramani inatoka moja kwa moja kwenye hifadhidata.', ha: 'Bayanan taswira sun fito kai tsaye daga rumbun bayanai.', yo: 'Àlàyé mápù wá láti ibi ìpamọ́ dátà wa.', zu: 'Idatha yemephu ivela ngokuqondile kudathabheyisi.', am: 'የካርታ መረጃ ከመረጃ ቋታችን በቀጥታ ይመጣል።', af: 'Kaartdata kom direk uit die databasis. Klik enige merker om die hond of Google Maps te sien.' }],

        // Footer
        ['The safe, compassionate dog-only rehoming sanctuary connecting loving adopters with genuine dog providers.', { es: 'El santuario seguro y compasivo dedicado exclusivamente a conectar adoptantes amorosos con cuidadores reales.', fr: 'Le sanctuaire sûr et bienveillant dédié exclusivement à relier des adoptants aimants aux refuges.', de: 'Das sichere, einfühlsame Vermittlungszentrum für Hunde und liebevolle Familien.', ar: 'الملاذ الآمن المخصص للكلاب فقط لربط المتبنين المحبين بموفري الرعاية الموثوقين.', sw: 'Kimbilio salama linalounganisha walezi wenye upendo na watoa huduma halisi wa mbwa.', ha: 'Wuri mai aminci da ke haɗa masu riko masu kauna da masu kula da karnuka.', yo: 'Ibi ààbò tó ń so olùgbà pọ̀ mọ́ àwọn olùpèsè ajá gidi.', zu: 'Indawo ephephile exhumanisa abathathi abanothando nabahlinzeki bezinja.', am: 'አፍቃሪ አሳዳጊዎችን ከእውነተኛ የውሻ አቅራቢዎች ጋር የሚያገናኝ ደህንነቱ የተጠበቀ መድረክ።', af: 'Die veilige, deernisvolle honde-hawe wat liefdevolle aannemers met egte verskaffers verbind.' }],
        ['Navigation', { es: 'Navegación', fr: 'Navigation', de: 'Navigation', ar: 'التنقل', sw: 'Urambazaji', ha: 'Kewaya', yo: 'Ìtọ́sọ́nà', zu: 'Ukuzulazula', am: 'አሰሳ', af: 'Navigasie' }],
        ['Accounts', { es: 'Cuentas', fr: 'Comptes', de: 'Konten', ar: 'الحسابات', sw: 'Akaunti', ha: 'Asusu', yo: 'Àwọn Àkọọ́lẹ̀', zu: 'Ama-akhawunti', am: 'መለያዎች', af: 'Rekeninge' }],
        ['Log In / Sign In', { es: 'Iniciar Sesión', fr: 'Connexion', de: 'Anmelden', ar: 'تسجيل الدخول', sw: 'Ingia', ha: 'Shiga', yo: 'Wọlé', zu: 'Ngena', am: 'ግባ', af: 'Teken In' }],
        ['Create Adopter Account', { es: 'Crear Cuenta de Adoptante', fr: 'Créer un Compte Adoptant', de: 'Adoptanten-Konto Erstellen', ar: 'إنشاء حساب متبنٍ', sw: 'Fungua Akaunti ya Mlezi', ha: 'Buɗe Asusun Mai Riko', yo: 'Ṣẹ̀dá Àkọọ́lẹ̀ Olùgbà', zu: 'Dala I-akhawunti Yomthathi', am: 'የአሳዳጊ መለያ ፍጠር', af: 'Skep Aannemer Rekening' }],
        ['Logged in as', { es: 'Conectado como', fr: 'Connecté en tant que', de: 'Angemeldet als', ar: 'مسجل باسم', sw: 'Umeingia kama', ha: 'An shiga a matsayin', yo: 'Wọlé gẹ́gẹ́ bí', zu: 'Ungene njenge', am: 'ገብተዋል እንደ', af: 'Aangeteken as' }],
        ['Rehoming Hotline', { es: 'Línea de Ayuda', fr: 'Ligne d\'Assistance', de: 'Notfall-Hotline', ar: 'خط المساعدة', sw: 'Simu ya Msaada', ha: 'Layin Taimako', yo: 'Ìlà Ìrànwọ́', zu: 'Ucingo Losizo', am: 'የእርዳታ ስልክ', af: 'Hulplyn' }],
        ['Direct telephone assistance for urgent cases:', { es: 'Asistencia telefónica directa para casos urgentes:', fr: 'Assistance téléphonique directe pour les urgences :', de: 'Direkte telefonische Hilfe in dringenden Fällen:', ar: 'مساعدة هاتفية مباشرة للحالات العاجلة:', sw: 'Msaada wa simu kwa kesi za dharura:', ha: 'Taimakon waya kai tsaye:', yo: 'Ìrànwọ́ fóònù fún ìṣòro kíákíá:', zu: 'Usizo locingo ezimeni eziphuthumayo:', am: 'ለአስቸኳይ ጉዳዮች ቀጥተኛ የስልክ እርዳታ:', af: 'Direkte telefoniese bystand vir dringende gevalle:' }],
        ['Available 24/7/365', { es: 'Disponible 24/7/365', fr: 'Disponible 24h/24 et 7j/7', de: 'Rund um die Uhr erreichbar', ar: 'متاح على مدار الساعة 24/7', sw: 'Inapatikana 24/7', ha: 'Ana samu 24/7', yo: 'Wà 24/7', zu: 'Iyatholakala 24/7', am: '24/7 ይገኛል', af: 'Beskikbaar 24/7/365' }],
        ['Compassionate', { es: 'Compasivo', fr: 'Bienveillant', de: 'Einfühlsam', ar: 'رحيم', sw: 'Huruma', ha: 'Tausayi', yo: 'Àánú', zu: 'Ububele', am: 'ሩህሩህ', af: 'Deernisvol' }],
        ['Verified', { es: 'Verificado', fr: 'Vérifié', de: 'Geprüft', ar: 'موثق', sw: 'Imethibitishwa', ha: 'Tabbatacce', yo: 'Tó Dájú', zu: 'Kuqinisekisiwe', am: 'የተረጋገጠ', af: 'Geverifieer' }],
        ['Safe', { es: 'Seguro', fr: 'Sûr', de: 'Sicher', ar: 'آمن', sw: 'Salama', ha: 'Aminci', yo: 'Ààbò', zu: 'Kuphephile', am: 'ደህንነቱ የተጠበቀ', af: 'Veilig' }],

        // Chat Widget
        ['Chat with Us', { es: 'Chatea con Nosotros', fr: 'Discuter avec Nous', de: 'Mit Uns Chatten', ar: 'تحدث معنا', sw: 'Zungumza Nasi', ha: 'Yi Hira Da Mu', yo: 'Bá Wa Sọ̀rọ̀', zu: 'Xoxa Nathi', am: 'ከእኛ ጋር ይወያዩ', af: 'Gesels Met Ons' }],
        ['Chat with Sanctuary', { es: 'Chat con el Santuario', fr: 'Discussion avec le Refuge', de: 'Chat mit dem Zentrum', ar: 'دردشة مع الملاذ', sw: 'Gumzo na Kimbilio', ha: 'Hira da Wurin Kula', yo: 'Ìjíròrò pẹ̀lú Ibi Ààbò', zu: 'Xoxa Nendawo Yokuhlenga', am: 'ከማሳደጊያው ጋር ይወያዩ', af: 'Gesels Met Skuiling' }],
        ['Direct email support', { es: 'Soporte directo por correo', fr: 'Support direct par e-mail', de: 'Direkter E-Mail-Support', ar: 'دعم مباشر عبر البريد', sw: 'Msaada wa barua pepe moja kwa moja', ha: 'Tallafin imel kai tsaye', yo: 'Ìrànwọ́ ìmeèlì tààrà', zu: 'Usizo nge-imeyili ngokuqondile', am: 'ቀጥተኛ የኢሜይል ድጋፍ', af: 'Direkte e-pos ondersteuning' }],
        ['Ask about adoption fees, payment accounts, or any dog! Your message is emailed directly to our rescue team.', { es: '¡Pregunta sobre tarifas de adopción, cuentas de pago o cualquier perro! Tu mensaje se envía directamente por correo a nuestro equipo.', fr: 'Posez vos questions sur les frais d\'adoption, comptes de paiement ou nos chiens ! Votre message est envoyé par e-mail à notre équipe.', de: 'Fragen Sie nach Gebühren, Zahlungskonten oder einem Hund! Ihre Nachricht geht direkt per E-Mail an unser Team.', ar: 'اسأل عن رسوم التبني أو حسابات الدفع أو أي كلب! تُرسل رسالتك مباشرة إلى فريقنا.', sw: 'Uliza kuhusu ada ya uasili, akaunti za malipo, au mbwa yeyote! Ujumbe wako unatumwa kwa barua pepe moja kwa moja.', ha: 'Yi tambaya game da kuɗin riko ko asusun biya! Za a aika saƙonku kai tsaye.', yo: 'Béèrè nípa owó ìgbà-sílé tàbí àkọọ́lẹ̀ ìsanwó! A ó fi ìránṣẹ́ rẹ ránṣẹ́ tààrà.', zu: 'Buza ngezimali zokuthatha noma ama-akhawunti! Umlayezo wakho uthunyelwa nge-imeyili.', am: 'ስለ ጉዲፈቻ ክፍያ፣ የክፍያ ሂሳብ ወይም ስለማንኛውም ውሻ ይጠይቁ! መልእክትዎ በቀጥታ በኢሜይል ይላካል።', af: 'Vra oor aannemingsfooie, betaalrekeninge of enige hond! Jou boodskap word direk ge-epos aan ons span.' }],
        ['Send Message', { es: 'Enviar Mensaje', fr: 'Envoyer le Message', de: 'Nachricht Senden', ar: 'إرسال الرسالة', sw: 'Tuma Ujumbe', ha: 'Aika Saƙo', yo: 'Fi Ìránṣẹ́ Ránṣẹ́', zu: 'Thumela Umlayezo', am: 'መልእክት ላክ', af: 'Stuur Boodskap' }],
        ['Your full name', { es: 'Tu nombre completo', fr: 'Votre nom complet', de: 'Ihr vollständiger Name', ar: 'اسمك الكامل', sw: 'Jina lako kamili', ha: 'Cikakken sunanka', yo: 'Orúkọ rẹ ní kíkún', zu: 'Igama lakho eliphelele', am: 'ሙሉ ስምዎ', af: 'Jou volle naam' }],
        ['Your email', { es: 'Tu correo electrónico', fr: 'Votre e-mail', de: 'Ihre E-Mail', ar: 'بريدك الإلكتروني', sw: 'Barua pepe yako', ha: 'Imel dinka', yo: 'Ìmeèlì rẹ', zu: 'I-imeyili yakho', am: 'ኢሜይልዎ', af: 'Jou e-pos' }],
        ['Subject (e.g. Payment account or dog question)', { es: 'Asunto (ej. Cuenta de pago o duda sobre un perro)', fr: 'Objet (ex. Compte de paiement ou question)', de: 'Betreff (z. B. Zahlungskonto oder Hundefrage)', ar: 'الموضوع (مثل حساب الدفع أو استفسار)', sw: 'Mada (mf. Akaunti ya malipo au swali)', ha: 'Batun (misali asusun biya)', yo: 'Kókó ọ̀rọ̀ (àpẹẹrẹ: àkọọ́lẹ̀ ìsanwó)', zu: 'Isihloko (isib. I-akhawunti noma umbuzo)', am: 'ርዕስ (ለምሳሌ የክፍያ ሂሳብ ወይም ጥያቄ)', af: 'Onderwerp (bv. Betaalrekening of hondevraag)' }],
        ['Write your message...', { es: 'Escribe tu mensaje...', fr: 'Écrivez votre message...', de: 'Schreiben Sie Ihre Nachricht...', ar: 'اكتب رسالتك...', sw: 'Andika ujumbe wako...', ha: 'Rubuta saƙonka...', yo: 'Kọ ìránṣẹ́ rẹ...', zu: 'Bhala umlayezo wakho...', am: 'መልእክትዎን ይጻፉ...', af: 'Skryf jou boodskap...' }],

        // Dashboards Sidebar, Stats & Status Summaries
        ['Dashboard', { es: 'Panel', fr: 'Tableau de Bord', de: 'Dashboard', ar: 'لوحة التحكم', sw: 'Dashibodi', ha: 'Allon Kulawa', yo: 'Pátákò', zu: 'Ideshibhodi', am: 'ዳሽቦርድ', af: 'Paneel' }],
        ['My Applications', { es: 'Mis Solicitudes', fr: 'Mes Demandes', de: 'Meine Anträge', ar: 'طلباتي', sw: 'Maombi Yangu', ha: 'Bukatuna', yo: 'Àwọn Ìbéèrè Mi', zu: 'Izicelo Zami', am: 'ማመልከቻዎቼ', af: 'My Aansoeke' }],
        ['Browse Dogs', { es: 'Explorar Perros', fr: 'Parcourir les Chiens', de: 'Hunde Durchsuchen', ar: 'تصفح الكلاب', sw: 'Vinjari Mbwa', ha: 'Bincika Karnuka', yo: 'Ṣàwárí Àwọn Ajá', zu: 'Bhrawuza Izinja', am: 'ውሾችን ይመልከቱ', af: 'Blaai Honde' }],
        ['Live Map', { es: 'Mapa en Vivo', fr: 'Carte en Direct', de: 'Live-Karte', ar: 'الخريطة المباشرة', sw: 'Ramani', ha: 'Taswira', yo: 'Mápù', zu: 'Imephu', am: 'ቀጥታ ካርታ', af: 'Regstreekse Kaart' }],
        ['Interactive Map', { es: 'Mapa Interactivo', fr: 'Carte Interactive', de: 'Interaktive Karte', ar: 'الخريطة التفاعلية', sw: 'Ramani Shirikishi', ha: 'Taswira', yo: 'Mápù', zu: 'Imephu', am: 'በይነተገናኝ ካርታ', af: 'Interaktiewe Kaart' }],
        ['Interactive Sanctuary Map', { es: 'Mapa Interactivo del Santuario', fr: 'Carte Interactive du Refuge', de: 'Interaktive Zentrumskarte', ar: 'خريطة الملاذ التفاعلية', sw: 'Ramani ya Kimbilio', ha: 'Taswirar Wuri', yo: 'Mápù Ibi Ààbò', zu: 'Imephu Yendawo', am: 'የማሳደጊያው ካርታ', af: 'Interaktiewe Skuiling Kaart' }],
        ['Explore dogs available for adoption across cities and locations in real time.', { es: 'Explora en tiempo real los perros disponibles para adopción por ciudad y ubicación.', fr: 'Explorez en temps réel les chiens disponibles à l\'adoption selon leur ville et localisation.', de: 'Entdecken Sie verfügbare Hunde nach Städten und Standorten in Echtzeit.', ar: 'استكشف الكلاب المتاحة للتبني عبر المدن والمواقع في الوقت الفعلي.', sw: 'Gundua mbwa wanaopatikana kwa wakati halisi.', ha: 'Bincika karnukan da ke samuwa a birane daban-daban.', yo: 'Ṣàwárí àwọn ajá tó wà ní àwọn ìlú lọ́wọ́lọ́wọ́.', zu: 'Hlola izinja ezitholakalayo emadolobheni ngalesi sikhathi.', am: 'ለጉዲፈቻ የቀረቡ ውሾችን በየከተማው በቀጥታ ይመልከቱ።', af: 'Verken beskikbare honde oor stede en liggings in reële tyd.' }],
        ['Live Sync Map', { es: 'Mapa en Vivo', fr: 'Carte Synchronisée', de: 'Live-Sync-Karte', ar: 'خريطة متزامنة', sw: 'Ramani ya Moja kwa Moja', ha: 'Taswira Kai Tsaye', yo: 'Mápù Lójú-ẹsẹ̀', zu: 'Imephu Ephilayo', am: 'ቀጥታ ካርታ', af: 'Regstreekse Kaart' }],
        ['Profile Settings', { es: 'Configuración de Perfil', fr: 'Paramètres du Profil', de: 'Profileinstellungen', ar: 'إعدادات الملف الشخصي', sw: 'Mipangilio ya Wasifu', ha: 'Saitunan Bayani', yo: 'Àtòjọ Pẹ́ẹ̀lì', zu: 'Izilungiselelo Zephrofayela', am: 'የመገለጫ ቅንብሮች', af: 'Profielinstellings' }],
        ['Notifications', { es: 'Notificaciones', fr: 'Notifications', de: 'Benachrichtigungen', ar: 'الإشعارات', sw: 'Arifa', ha: 'Sanarwa', yo: 'Àwọn Ìfitọ́nilétí', zu: 'Izaziso', am: 'ማሳወቂያዎች', af: 'Kennisgewings' }],
        ['GOOD MORNING', { es: 'BUENOS DÍAS', fr: 'BONJOUR', de: 'GUTEN MORGEN', ar: 'صباح الخير', sw: 'HABARI YA ASUBUHI', ha: 'INA KWANA', yo: 'E KÁÀRỌ̀', zu: 'SAWUBONA', am: 'እንደምን አደሩ', af: 'GOEIEMÔRE' }],
        ['Total Applications', { es: 'Total de Solicitudes', fr: 'Total des Demandes', de: 'Anträge Gesamt', ar: 'إجمالي الطلبات', sw: 'Jumla ya Maombi', ha: 'Jimillar Bukatu', yo: 'Àpapọ̀ Ìbéèrè', zu: 'Isamba Sezicelo', am: 'ጠቅላላ ማመልከቻዎች', af: 'Totale Aansoeke' }],
        ['All submitted requests', { es: 'Todas las solicitudes enviadas', fr: 'Toutes les demandes envoyées', de: 'Alle gesendeten Anträge', ar: 'جميع الطلبات المقدمة', sw: 'Maombi yote yaliyotumwa', ha: 'Duk bukatun da aka aika', yo: 'Gbogbo ìbéèrè tí a fi ránṣẹ́', zu: 'Zonke izicelo ezithunyelwe', am: 'የቀረቡ ማመልከቻዎች በሙሉ', af: 'Alle ingediende versoeke' }],
        ['Pending', { es: 'Pendiente', fr: 'En Attente', de: 'Ausstehend', ar: 'قيد الانتظار', sw: 'Inasubiri', ha: 'Ana Jira', yo: 'Ń Retí', zu: 'Kulindile', am: 'በመጠባበቅ ላይ', af: 'Hangend' }],
        ['Pending Review', { es: 'Pendiente de Revisión', fr: 'En Attente d\'Examen', de: 'Prüfung Ausstehend', ar: 'بانتظار المراجعة', sw: 'Inasubiri Ukaguzi', ha: 'Ana Jiran Bincike', yo: 'Ń Retí Àyẹ̀wò', zu: 'Kulindwe Ukubuyekezwa', am: 'ግምገማ በመጠበቅ ላይ', af: 'Wag Op Hersiening' }],
        ['Awaiting review', { es: 'Esperando revisión', fr: 'En attente de vérification', de: 'Wartet auf Prüfung', ar: 'بانتظار المراجعة', sw: 'Inasubiri ukaguzi', ha: 'Ana jiran dubawa', yo: 'Ń retí àyẹ̀wò', zu: 'Kulinde ukubuyekezwa', am: 'ግምገማ በመጠበቅ ላይ', af: 'Wag op hersiening' }],
        ['Under Review', { es: 'En Revisión', fr: 'En Cours d\'Examen', de: 'In Prüfung', ar: 'قيد المراجعة', sw: 'Inakaguliwa', ha: 'Ana Dubawa', yo: 'Lábẹ́ Àyẹ̀wò', zu: 'Iyabuyekezwa', am: 'በግምገማ ላይ', af: 'Onder Hersiening' }],
        ['Being evaluated', { es: 'Siendo evaluado', fr: 'En cours d\'évaluation', de: 'Wird bewertet', ar: 'جاري التقييم', sw: 'Inatathminiwa', ha: 'Ana tantancewa', yo: 'Wọ́n ń ṣàyẹ̀wò rẹ̀', zu: 'Iyahlolwa', am: 'በመገምገም ላይ', af: 'Word geëvalueer' }],
        ['Approved', { es: 'Aprobada', fr: 'Approuvée', de: 'Genehmigt', ar: 'موافق عليه', sw: 'Imeidhinishwa', ha: 'An Amince', yo: 'Fọwọ́sí', zu: 'Kuvunyiwe', am: 'ጸድቋል', af: 'Goedgekeur' }],
        ['Accepted applications', { es: 'Solicitudes aceptadas', fr: 'Demandes acceptées', de: 'Angenommene Anträge', ar: 'الطلبات المقبولة', sw: 'Maombi yaliyokubaliwa', ha: 'Bukatun da aka karba', yo: 'Àwọn ìbéèrè tí a gbà', zu: 'Izicelo ezamukelwe', am: 'ተቀባይነት ያገኙ ማመልከቻዎች', af: 'Aanvaarde aansoeke' }],
        ['Rejected', { es: 'Rechazada', fr: 'Refusée', de: 'Abgelehnt', ar: 'مرفوض', sw: 'Imekataliwa', ha: 'An Ƙi', yo: 'Kọ̀', zu: 'Kwaliwe', am: 'ውድቅ ተደርጓል', af: 'Afgekeur' }],
        ['Unsuccessful requests', { es: 'Solicitudes rechazadas', fr: 'Demandes refusées', de: 'Abgelehnte Anträge', ar: 'الطلبات غير المقبولة', sw: 'Maombi yasiyofanikiwa', ha: 'Bukatun da basu yi nasara ba', yo: 'Àwọn ìbéèrè tí kò ṣe é gbà', zu: 'Izicelo ezingaphumelelanga', am: 'ያልተሳኩ ማመልከቻዎች', af: 'Onsuksesvolle versoeke' }],
        ['Adopted', { es: 'Adoptado', fr: 'Adopté', de: 'Adoptiert', ar: 'تم التبني', sw: 'Amepokelewa', ha: 'An Rike', yo: 'Ti Gbà Sílé', zu: 'Uthathiwe', am: 'ተወስዷል', af: 'Aangeneem' }],
        ['Rehomed', { es: 'Reubicado', fr: 'Réadopté', de: 'Vermittelt', ar: 'تم التوطين', sw: 'Amepata Makao', ha: 'Ya Samu Gida', yo: 'Ti Rí Ilé', zu: 'Uthole Ikhaya', am: 'ቤት አግኝቷል', af: 'Hervestig' }],
        ['Forever companions', { es: 'Compañeros para siempre', fr: 'Compagnons pour la vie', de: 'Gefährten fürs Leben', ar: 'رفاق مدى الحياة', sw: 'Marafiki wa kudumu', ha: 'Abokan rayuwa', yo: 'Àwọn ọ̀rẹ́ ayérayé', zu: 'Abangani baphakade', am: 'የዕድሜ ልክ ጓደኞች', af: 'Lewenslange metgeselle' }],
        ['Available', { es: 'Disponible', fr: 'Disponible', de: 'Verfügbar', ar: 'متاح', sw: 'Inapatikana', ha: 'Akwai', yo: 'Wà', zu: 'Iyatholakala', am: 'ዝግጁ', af: 'Beskikbaar' }],
        ['Applied', { es: 'Solicitado', fr: 'Demandé', de: 'Beantragt', ar: 'تم التقديم', sw: 'Imeombwa', ha: 'An Nema', yo: 'Ti Béèrè', zu: 'Kufakiwe Isicelo', am: 'አመልክተዋል', af: 'Aansoek Gedoen' }],
        ['+ Apply for a Dog', { es: '+ Solicitar un Perro', fr: '+ Demander un Chien', de: '+ Hund Beantragen', ar: '+ التقدم لتبني كلب', sw: '+ Omba Mbwa', ha: '+ Nemi Kare', yo: '+ Béèrè Ajá', zu: '+ Faka Isicelo Senja', am: '+ ለውሻ ያመልክቱ', af: '+ Doen Aansoek Vir \'n Hond' }],
        ['Browse Available Dogs →', { es: 'Explorar Perros Disponibles →', fr: 'Voir les Chiens Disponibles →', de: 'Verfügbare Hunde Ansehen →', ar: 'تصفح الكلاب المتاحة →', sw: 'Tazama Mbwa →', ha: 'Duba Karnuka →', yo: 'Wo Àwọn Ajá →', zu: 'Buka Izinja →', am: 'ውሾችን ይመልከቱ →', af: 'Blaai Beskikbare Honde →' }],
        ['Application Status Breakdown', { es: 'Desglose de Solicitudes', fr: 'Répartition des Demandes', de: 'Antragsübersicht', ar: 'توزيع حالات الطلبات', sw: 'Mgawanyo wa Maombi', ha: 'Rabe-raben Bukatu', yo: 'Ìpín Àwọn Ìbéèrè', zu: 'Ukuhlukaniswa Kwezicelo', am: 'የማመልከቻዎች ዝርዝር', af: 'Aansoekstatus Uiteensetting' }],
        ['Visual proportion of all submitted across each stage.', { es: 'Proporción visual de todas las solicitudes enviadas por etapa.', fr: 'Répartition visuelle des demandes soumises par étape.', de: 'Visuelle Aufteilung aller Anträge nach Phase.', ar: 'التوزيع المرئي لجميع الطلبات حسب كل مرحلة.', sw: 'Mgawanyo wa maombi katika kila hatua.', ha: 'Rabe-raben bukatu a kowane mataki.', yo: 'Ìpín gbogbo ìbéèrè ní ìpele kọ̀ọ̀kan.', zu: 'Ukuhlukaniswa kwezicelo esigabeni ngasinye.', am: 'በእያንዳንዱ ደረጃ የቀረቡ ማመልከቻዎች ድርሻ።', af: 'Visuele verdeling van alle ingediende aansoeke per stadium.' }],
        ['Total Applications:', { es: 'Total de Solicitudes:', fr: 'Total des Demandes :', de: 'Anträge Gesamt:', ar: 'إجمالي الطلبات:', sw: 'Jumla ya Maombi:', ha: 'Jimillar Bukatu:', yo: 'Àpapọ̀ Ìbéèrè:', zu: 'Isamba Sezicelo:', am: 'ጠቅላላ ማመልከቻዎች:', af: 'Totale Aansoeke:' }],
        ['The dog provider is carefully reviewing your application details.', { es: 'El cuidador está revisando cuidadosamente los detalles de tu solicitud.', fr: 'Le refuge examine attentivement les détails de votre demande.', de: 'Der Anbieter prüft Ihre Antragsdetails sorgfältig.', ar: 'يقوم موفر الرعاية بمراجعة تفاصيل طلبك بعناية.', sw: 'Mtoa huduma anakagua maelezo ya ombi lako kwa makini.', ha: 'Mai bayarwa yana duba cikakken bayanin bukatarka da kyau.', yo: 'Olùpèsè ń ṣàyẹ̀wò ìbéèrè rẹ dáadáa.', zu: 'Umhlinzeki uhlola imininingwane yesicelo sakho ngokucophelela.', am: 'የውሻው አቅራቢ ማመልከቻዎን በጥንቃቄ እየገመገመ ነው።', af: 'Die verskaffer hersien jou aansoekbesonderhede noukeurig.' }],
        ['Your application has been approved by the dog provider. Complete payment to finalize rehoming.', { es: 'Tu solicitud fue aprobada por el cuidador. Completa el pago para finalizar la adopción.', fr: 'Votre demande a été approuvée par le refuge. Finalisez le paiement pour conclure l\'adoption.', de: 'Ihr Antrag wurde genehmigt. Schließen Sie die Zahlung ab, um die Vermittlung abzuschließen.', ar: 'تمت الموافقة على طلبك. أكمل الدفع لإتمام التبني.', sw: 'Ombi lako limeidhinishwa. Kamilisha malipo ili kukamilisha uasili.', ha: 'An amince da bukatarka. Kammala biya don kammala riko.', yo: 'Olùpèsè ti fọwọ́sí ìbéèrè rẹ. Parí ìsanwó láti gba ajá náà.', zu: 'Isicelo sakho sivunyiwe. Qedela inkokhelo ukuze uthathe inja.', am: 'ማመልከቻዎ ጸድቋል። ጉዲፈቻውን ለማጠናቀቅ ክፍያ ይፈጽሙ።', af: 'Jou aansoek is goedgekeur. Voltooi betaling om die aanneming af te handel.' }],
        ['Adoption payment confirmed and dog rehomed.', { es: 'Pago de adopción confirmado y perro reubicado.', fr: 'Paiement d\'adoption confirmé et chien réadopté.', de: 'Zahlung bestätigt und Hund vermittelt.', ar: 'تم تأكيد دفع التبني وتوطين الكلب.', sw: 'Malipo yamethibitishwa na mbwa amepata makao.', ha: 'An tabbatar da biya kuma kare ya samu gida.', yo: 'Ìsanwó ti fọwọ́sí ajá sì ti rí ilé.', zu: 'Inkokhelo iqinisekisiwe futhi inja ithole ikhaya.', am: 'የጉዲፈቻ ክፍያ ተረጋግጧል እና ውሻው ቤት አግኝቷል።', af: 'Aannemingsbetaling bevestig en hond hervestig.' }],
        ['Your application is waiting for provider review.', { es: 'Tu solicitud está esperando la revisión del cuidador.', fr: 'Votre demande est en attente d\'examen par le refuge.', de: 'Ihr Antrag wartet auf Prüfung durch den Anbieter.', ar: 'طلبك في انتظار مراجعة الموفر.', sw: 'Ombi lako linasubiri ukaguzi wa mtoa huduma.', ha: 'Bukatarka tana jiran dubawa.', yo: 'Ìbéèrè rẹ ń retí àyẹ̀wò olùpèsè.', zu: 'Isicelo sakho silinde ukubuyekezwa.', am: 'ማመልከቻዎ የአቅራቢውን ግምገማ በመጠበቅ ላይ ነው።', af: 'Jou aansoek wag op hersiening deur die verskaffer.' }],
        ['Your application was not approved. View the provider\'s feedback.', { es: 'Tu solicitud no fue aprobada. Consulta los comentarios del cuidador.', fr: 'Votre demande n\'a pas été approuvée. Consultez le retour du refuge.', de: 'Ihr Antrag wurde nicht genehmigt. Sehen Sie sich das Feedback an.', ar: 'لم تتم الموافقة على طلبك. اعرض ملاحظات الموفر.', sw: 'Ombi lako halikukubaliwa. Tazama maoni ya mtoa huduma.', ha: 'Ba a amince da bukatarka ba. Duba jawabin mai bayarwa.', yo: 'A kò fọwọ́sí ìbéèrè rẹ. Wo èsì olùpèsè.', zu: 'Isicelo sakho asivunywanga. Buka impendulo yomhlinzeki.', am: 'ማመልከቻዎ ተቀባይነት አላገኘም። አስተያየቱን ይመልከቱ።', af: 'Jou aansoek is nie goedgekeur nie. Kyk na die verskaffer se terugvoer.' }],
        ['No applications started yet', { es: 'Aún no hay solicitudes iniciadas', fr: 'Aucune demande commencée', de: 'Noch keine Anträge gestartet', ar: 'لم تبدأ أي طلبات بعد', sw: 'Hakuna maombi yaliyoanzishwa', ha: 'Ba a fara wata bukata ba tukuna', yo: 'Kò sí ìbéèrè tí a bẹ̀rẹ̀ síbẹ̀', zu: 'Azikho izicelo ezithunyelwe okwamanje', am: 'ገና ምንም ማመልከቻ አልተጀመረም', af: 'Nog geen aansoeke begin nie' }],
        ['Explore our dogs and submit your 4-step adoption application.', { es: 'Explora nuestros perros y envía tu solicitud en 4 pasos.', fr: 'Découvrez nos chiens et soumettez votre demande d\'adoption en 4 étapes.', de: 'Entdecken Sie unsere Hunde und senden Sie Ihren 4-Schritte-Antrag.', ar: 'استكشف كلابنا وقدّم طلب التبني في 4 خطوات.', sw: 'Chunguza mbwa wetu na utume ombi lako la hatua 4.', ha: 'Bincika karnukanmu kuma ka aika bukatar riko.', yo: 'Ṣàwárí àwọn ajá wa kí o sì fi ìbéèrè rẹ ránṣẹ́.', zu: 'Hlola izinja zethu bese uthumela isicelo sakho.', am: 'ውሾቻችንን ይመልከቱ እና ባለ 4-ደረጃ ማመልከቻ ያስገቡ።', af: 'Verken ons honde en dien jou 4-stap aannemingsaansoek in.' }],

        // Payment Coordination Flow
        ['Proceed to Payment', { es: 'Proceder al Pago', fr: 'Procéder au Paiement', de: 'Zur Zahlung', ar: 'المتابعة للدفع', sw: 'Endelea na Malipo', ha: 'Ci Gaba da Biya', yo: 'Tẹ̀síwájú sí Ìsanwó', zu: 'Qhubeka Nokukhokha', am: 'ወደ ክፍያ ይቀጥሉ', af: 'Gaan Voort Na Betaling' }],
        ['Change Payment Method', { es: 'Cambiar Método de Pago', fr: 'Changer de Méthode de Paiement', de: 'Zahlungsmethode Ändern', ar: 'تغيير طريقة الدفع', sw: 'Badilisha Njia ya Malipo', ha: 'Sauya Hanyar Biya', yo: 'Yí Ọ̀nà Ìsanwó Padà', zu: 'Shintsha Indlela Yokukhokha', am: 'የክፍያ ዘዴ ይቀይሩ', af: 'Verander Betaalmetode' }],
        ['View Application', { es: 'Ver Solicitud', fr: 'Voir la Demande', de: 'Antrag Ansehen', ar: 'عرض الطلب', sw: 'Tazama Ombi', ha: 'Duba Bukata', yo: 'Wo Ìbéèrè', zu: 'Buka Isicelo', am: 'ማመልከቻ ይመልከቱ', af: 'Sien Aansoek' }],
        ['View Feedback', { es: 'Ver Comentarios', fr: 'Voir l\'Avis', de: 'Feedback Ansehen', ar: 'عرض الملاحظات', sw: 'Tazama Maoni', ha: 'Duba Jawabi', yo: 'Wo Èsì', zu: 'Buka Impendulo', am: 'ግብረመልስ ይመልከቱ', af: 'Sien Terugvoer' }],
        ['View Receipt', { es: 'Ver Recibo', fr: 'Voir le Reçu', de: 'Beleg Ansehen', ar: 'عرض الإيصال', sw: 'Tazama Risiti', ha: 'Duba Rasit', yo: 'Wo Ìwé Ìsanwó', zu: 'Buka Irisidi', am: 'ደረሰኝ ይመልከቱ', af: 'Sien Kwitansie' }],
        ['Payment due', { es: 'Pago pendiente', fr: 'Paiement dû', de: 'Zahlung fällig', ar: 'الدفع مستحق', sw: 'Malipo yanahitajika', ha: 'Ana jiran biya', yo: 'Ìsanwó kù', zu: 'Inkokhelo iyadingeka', am: 'ክፍያ ይጠበቃል', af: 'Betaling verskuldig' }],
        ['Account Details Received', { es: 'Datos de Cuenta Recibidos', fr: 'Coordonnées Reçues', de: 'Kontodaten Erhalten', ar: 'تم استلام بيانات الحساب', sw: 'Maelezo ya Akaunti Yamepokelewa', ha: 'An Karɓi Bayanan Asusu', yo: 'A Ti Gba Àlàyé Àkọọ́lẹ̀', zu: 'Imininingwane Ye-akhawunti Itholiwe', am: 'የክፍያ ሂሳብ መረጃ ደርሷል', af: 'Rekeningbesonderhede Ontvang' }],
        ['Payment Submitted · Verifying', { es: 'Pago Enviado · Verificando', fr: 'Paiement Envoyé · Vérification', de: 'Zahlung Gesendet · Wird Geprüft', ar: 'تم إرسال الدفع · جاري التحقق', sw: 'Malipo Yametumwa · Inathibitishwa', ha: 'An Aika Biya · Ana Tabbatarwa', yo: 'Ìsanwó Ti Ránṣẹ́ · Àyẹ̀wò', zu: 'Inkokhelo Ithunyelwe · Iyahlolwa', am: 'ክፍያ ተልኳል · በመረጋገጥ ላይ', af: 'Betaling Ingedien · Verifieer' }],
        ['Waiting for Provider Account Details', { es: 'Esperando los Datos de Cuenta del Refugio', fr: 'En Attente des Coordonnées du Refuge', de: 'Warten auf Kontodaten des Anbieters', ar: 'في انتظار بيانات حساب الموفر', sw: 'Inasubiri Maelezo ya Akaunti ya Mtoa Huduma', ha: 'Ana Jiran Bayanan Asusun Mai Bayarwa', yo: 'Ń Retí Àlàyé Àkọọ́lẹ̀ Olùpèsè', zu: 'Kulindwe Imininingwane Yomhlinzeki', am: 'የአቅራቢውን የሂሳብ መረጃ በመጠበቅ ላይ', af: 'Wag Op Verskaffer Se Rekeningbesonderhede' }],
        ['You selected', { es: 'Seleccionaste', fr: 'Vous avez choisi', de: 'Sie haben gewählt', ar: 'لقد اخترت', sw: 'Umechagua', ha: 'Ka zaɓi', yo: 'O yan', zu: 'Ukhethe', am: 'የመረጡት', af: 'Jy het gekies' }],
        ['. The provider has been notified and will send you the payment account details shortly.', { es: '. El proveedor ha sido notificado y te enviará los datos de la cuenta en breve.', fr: '. Le refuge a été informé et vous enverra les coordonnées de paiement sous peu.', de: '. Der Anbieter wurde benachrichtigt und sendet Ihnen in Kürze die Kontodaten.', ar: '. تم إشعار الموفر وسيرسل لك بيانات الحساب قريباً.', sw: '. Mtoa huduma amearifiwa na atakutumia maelezo ya akaunti hivi karibuni.', ha: '. An sanar da mai bayarwa kuma zai aiko maka da bayanan asusu ba da jimawa ba.', yo: '. A ti fi tó olùpèsè létí yóò sì fi àlàyé àkọọ́lẹ̀ ránṣẹ́ láìpẹ́.', zu: '. Umhlinzeki wazisiwe futhi uzokuthumelela imininingwane ye-akhawunti maduzane.', am: '. አቅራቢው ተነግሮታል እና የክፍያ ሂሳቡን በቅርቡ ይልክልዎታል።', af: '. Die verskaffer is in kennis gestel en sal gou die rekeningbesonderhede stuur.' }],
        ['. Waiting for the provider to confirm receipt.', { es: '. Esperando a que el proveedor confirme el recibo.', fr: '. En attente de confirmation de réception par le refuge.', de: '. Warten auf Bestätigung des Anbieters.', ar: '. في انتظار تأكيد الموفر للاستلام.', sw: '. Inasubiri mtoa huduma athibitishe.', ha: '. Ana jiran mai bayarwa ya tabbatar da karɓa.', yo: '. Ń retí kí olùpèsè fọwọ́sí i.', zu: '. Kulindwe ukuthi umhlinzeki aqinisekise.', am: '. አቅራቢው መድረሱን እስኪያረጋግጥ በመጠበቅ ላይ።', af: '. Wag vir die verskaffer om ontvangs te bevestig.' }],
        ['Copy Account', { es: 'Copiar Cuenta', fr: 'Copier le Compte', de: 'Konto Kopieren', ar: 'نسخ الحساب', sw: 'Nakili Akaunti', ha: 'Kwafi Asusu', yo: 'Da Àkọọ́lẹ̀ Kọ́', zu: 'Kopisha I-akhawunti', am: 'ሂሳብ ቅዳ', af: 'Kopieer Rekening' }],
        ['Copied!', { es: '¡Copiado!', fr: 'Copié !', de: 'Kopiert!', ar: 'تم النسخ!', sw: 'Imenakiliwa!', ha: 'An Kwafi!', yo: 'Ti Da Kọ́!', zu: 'Kukopishiwe!', am: 'ተቀድቷል!', af: 'Gekopieer!' }],
        ['I Have Sent Payment', { es: 'Ya Envié el Pago', fr: 'J\'ai Envoyé le Paiement', de: 'Zahlung Gesendet', ar: 'لقد أرسلت الدفع', sw: 'Nimetuma Malipo', ha: 'Na Aika Biya', yo: 'Mo Ti Fi Ìsanwó Ránṣẹ́', zu: 'Ngithumele Inkokhelo', am: 'ክፍያውን ልኬያለሁ', af: 'Ek Het Betaling Gestuur' }],
        ['After paying, enter your sender name, account used, or transaction ID below (no screenshot upload needed).', { es: 'Después de pagar, escribe abajo el nombre del remitente, cuenta usada o ID de transacción (no necesitas subir captura de pantalla).', fr: 'Après avoir payé, indiquez le nom de l\'expéditeur, le compte utilisé ou l\'ID de transaction ci-dessous (aucune capture requise).', de: 'Geben Sie nach der Zahlung unten Ihren Absendernamen, das verwendete Konto oder die Transaktions-ID ein (kein Screenshot nötig).', ar: 'بعد الدفع، أدخل اسم المرسل أو الحساب المستخدم أو رقم المعاملة أدناه (لا حاجة لرفع صورة).', sw: 'Baada ya kulipa, weka jina lako au namba ya muamala hapa chini (hakuna picha inayohitajika).', ha: 'Bayan biya, shigar da sunan mai aikawa ko lambar ciniki (ba sai an ɗora hoto ba).', yo: 'Lẹ́yìn ìsanwó, tẹ orúkọ tàbí nọ́mbà ìsanwó sí ìsàlẹ̀ (kò sí àwòrán tó yẹ).', zu: 'Ngemuva kokukhokha, faka igama lakho noma inombolo yokuthengiselana (akukho sithombe esidingekayo).', am: 'ክፍያውን ከከፈሉ በኋላ ስምዎን ወይም የግብይት መለያውን ከታች ያስገቡ (ስክሪንሾት መጫን አያስፈልግም)።', af: 'Ná betaling, tik jou sendernaam, rekening gebruik of transaksie-ID hieronder in (geen skermkiekie nodig nie).' }],
        ['Sender name, account used, or transaction ID (optional)', { es: 'Nombre del remitente, cuenta o ID de transacción (opcional)', fr: 'Nom de l\'expéditeur, compte ou ID (facultatif)', de: 'Absendername, Konto oder Transaktions-ID (optional)', ar: 'اسم المرسل أو الحساب أو رقم المعاملة (اختياري)', sw: 'Jina la mtumaji au namba ya muamala (hiari)', ha: 'Sunan mai aikawa ko lambar ciniki (na zaɓi)', yo: 'Orúkọ tàbí nọ́mbà ìsanwó (àṣàyàn)', zu: 'Igama lomthumeli noma i-ID (okuzithandela)', am: 'የላኪ ስም ወይም የግብይት መለያ (አማራጭ)', af: 'Sendernaam, rekening of transaksie-ID (opsioneel)' }],
        ['Adoption Summary', { es: 'Resumen de Adopción', fr: 'Résumé d\'Adoption', de: 'Adoptionsübersicht', ar: 'ملخص التبني', sw: 'Muhtasari wa Uasili', ha: 'Taƙaitaccen Riko', yo: 'Àkópọ̀ Ìgbà-sílé', zu: 'Isifinyezo Sokuthatha', am: 'የጉዲፈቻ ማጠቃለያ', af: 'Aannemingsopsomming' }],
        ['Complete Payment', { es: 'Completar Pago', fr: 'Finaliser le Paiement', de: 'Zahlung Abschließen', ar: 'إتمام الدفع', sw: 'Kamilisha Malipo', ha: 'Kammala Biya', yo: 'Parí Ìsanwó', zu: 'Qedela Inkokhelo', am: 'ክፍያውን ይጨርሱ', af: 'Voltooi Betaling' }],
        ['Payment Breakdown', { es: 'Desglose del Pago', fr: 'Détail du Paiement', de: 'Zahlungsaufstellung', ar: 'تفاصيل الدفع', sw: 'Mchanganuo wa Malipo', ha: 'Bayanan Biya', yo: 'Àlàyé Ìsanwó', zu: 'Ukuhlukaniswa Kwenkokhelo', am: 'የክፍያ ዝርዝር', af: 'Betalingsuiteensetting' }],
        ['Adoption fee', { es: 'Tarifa de adopción', fr: 'Frais d\'adoption', de: 'Schutzgebühr', ar: 'رسوم التبني', sw: 'Ada ya uasili', ha: 'Kuɗin riko', yo: 'Owó ìgbà-sílé', zu: 'Imali yokuthatha', am: 'የጉዲፈቻ ክፍያ', af: 'Aannemingsfooi' }],
        ['Additional charges', { es: 'Cargos adicionales', fr: 'Frais supplémentaires', de: 'Zusatzkosten', ar: 'رسوم إضافية', sw: 'Malipo ya ziada', ha: 'Ƙarin kuɗi', yo: 'Owó àfikún', zu: 'Izindleko ezengeziwe', am: 'ተጨማሪ ክፍያ', af: 'Bykomende koste' }],
        ['Total Amount', { es: 'Monto Total', fr: 'Montant Total', de: 'Gesamtbetrag', ar: 'المبلغ الإجمالي', sw: 'Kiasi Jumla', ha: 'Jimillar Kuɗi', yo: 'Àpapọ̀ Owó', zu: 'Inani Eliphelele', am: 'ጠቅላላ መጠን', af: 'Totale Bedrag' }],
        ['Select How You Want to Pay', { es: 'Selecciona Cómo Quieres Pagar', fr: 'Choisissez Votre Mode de Paiement', de: 'Zahlungsart Auswählen', ar: 'اختر طريقة الدفع المناسبة', sw: 'Chagua Jinsi Unavyotaka Kulipa', ha: 'Zaɓi Yadda Kake Son Biya', yo: 'Yan Bí O Ṣe Fẹ́ Sanwó', zu: 'Khetha Indlela Ofuna Ukukhokha Ngayo', am: 'እንዴት መክፈል እንደሚፈልጉ ይምረጡ', af: 'Kies Hoe Jy Wil Betaal' }],
        ['Choose your preferred payment method. The provider will review it and send you the payment account details.', { es: 'Elige tu método de pago preferido. El proveedor lo revisará y te enviará los datos de la cuenta.', fr: 'Choisissez votre mode de paiement préféré. Le refuge vous enverra les coordonnées du compte.', de: 'Wählen Sie Ihre bevorzugte Zahlungsmethode. Der Anbieter sendet Ihnen die Kontodaten.', ar: 'اختر طريقة الدفع المفضلة لديك، وسيقوم الموفر بإرسال بيانات الحساب إليك.', sw: 'Chagua njia unayopendelea. Mtoa huduma atakutumia maelezo ya akaunti.', ha: 'Zaɓi hanyar biya da kake so. Mai bayarwa zai aiko maka da bayanan asusu.', yo: 'Yan ọ̀nà ìsanwó rẹ. Olùpèsè yóò fi àlàyé àkọọ́lẹ̀ ránṣẹ́.', zu: 'Khetha indlela oyithandayo. Umhlinzeki uzokuthumelela i-akhawunti.', am: 'የሚመርጡትን የክፍያ ዘዴ ይምረጡ። አቅራቢው የክፍያ ሂሳቡን ይልክልዎታል።', af: 'Kies jou voorkeur-betaalmetode. Die verskaffer sal vir jou die rekeningbesonderhede stuur.' }],
        ['Selected', { es: 'Seleccionado', fr: 'Sélectionné', de: 'Ausgewählt', ar: 'محدد', sw: 'Imechaguliwa', ha: 'An Zaɓa', yo: 'Ti Yan', zu: 'Kukhethiwe', am: 'ተመርጧል', af: 'Gekies' }],
        ['I confirm the adoption fee amount and want the provider to send payment account details for my chosen method.', { es: 'Confirmo el monto de adopción y solicito al proveedor que envíe los datos de pago para el método elegido.', fr: 'Je confirme le montant et souhaite recevoir les coordonnées de paiement du refuge.', de: 'Ich bestätige den Betrag und möchte die Kontodaten für meine gewählte Methode erhalten.', ar: 'أؤكد مبلغ التبني وأطلب من الموفر إرسال بيانات الحساب للطريقة المختارة.', sw: 'Ninathibitisha kiasi na naomba maelezo ya akaunti.', ha: 'Na tabbatar da adadin kuɗin kuma ina buƙatar bayanan asusu.', yo: 'Mo fọwọ́sí iye owó náà mo sì fẹ́ àlàyé àkọọ́lẹ̀.', zu: 'Ngiyaqinisekisa inani futhi ngicela imininingwane ye-akhawunti.', am: 'የጉዲፈቻውን ክፍያ አረጋግጣለሁ እና የክፍያ ሂሳቡ እንዲላክልኝ እጠይቃለሁ።', af: 'Ek bevestig die bedrag en versoek rekeningbesonderhede vir die gekose metode.' }],
        ['Pay securely using your PayPal account', { es: 'Paga de forma segura con tu cuenta PayPal', fr: 'Payez en toute sécurité avec votre compte PayPal', de: 'Sicher mit Ihrem PayPal-Konto bezahlen', ar: 'ادفع بأمان باستخدام حساب PayPal', sw: 'Lipa kwa usalama kwa akaunti yako ya PayPal', ha: 'Biya cikin aminci da asusun PayPal', yo: 'Sanwó ní ààbò pẹ̀lú PayPal rẹ', zu: 'Khokha ngokuphepha nge-akhawunti yakho ye-PayPal', am: 'በ PayPal ሂሳብዎ በደህና ይክፈሉ', af: 'Betaal veilig met jou PayPal-rekening' }],
        ['Express checkout with Apple Pay', { es: 'Pago rápido con Apple Pay', fr: 'Paiement express avec Apple Pay', de: 'Express-Checkout mit Apple Pay', ar: 'دفع سريع عبر Apple Pay', sw: 'Malipo ya haraka na Apple Pay', ha: 'Biya cikin sauri da Apple Pay', yo: 'Ìsanwó kíákíá pẹ̀lú Apple Pay', zu: 'Ukukhokha okusheshayo nge-Apple Pay', am: 'በ Apple Pay በፍጥነት ይክፈሉ', af: 'Vinnige betaling met Apple Pay' }],
        ['Pay using your Chime $ChimeSign or account', { es: 'Paga con tu $ChimeSign o cuenta Chime', fr: 'Payez avec votre $ChimeSign ou compte Chime', de: 'Mit Chime $ChimeSign oder Konto zahlen', ar: 'ادفع باستخدام Chime أو $ChimeSign', sw: 'Lipa ukitumia Chime $ChimeSign', ha: 'Biya da Chime $ChimeSign', yo: 'Sanwó pẹ̀lú Chime $ChimeSign rẹ', zu: 'Khokha nge-Chime $ChimeSign yakho', am: 'በ Chime $ChimeSign ወይም ሂሳብ ይክፈሉ', af: 'Betaal met jou Chime $ChimeSign of rekening' }],
        ['Send instant payment with Cash App $Cashtag', { es: 'Envía pago al instante con Cash App $Cashtag', fr: 'Paiement instantané avec Cash App $Cashtag', de: 'Sofortzahlung mit Cash App $Cashtag', ar: 'أرسل دفعة فورية عبر Cash App $Cashtag', sw: 'Tuma malipo ya papo hapo na Cash App $Cashtag', ha: 'Aika biya nan take da Cash App $Cashtag', yo: 'Fi ìsanwó ránṣẹ́ kíákíá pẹ̀lú Cash App $Cashtag', zu: 'Thumela inkokhelo ngokushesha nge-Cash App $Cashtag', am: 'በ Cash App $Cashtag በፍጥነት ይላኩ', af: 'Stuur kitsbetaling met Cash App $Cashtag' }],

        // Provider & Admin Panels
        ['Needs Account', { es: 'Necesita Cuenta', fr: 'Compte Requis', de: 'Konto Erforderlich', ar: 'يحتاج إلى حساب', sw: 'Inahitaji Akaunti', ha: 'Yana Buƙatar Asusu', yo: 'Nílò Àkọọ́lẹ̀', zu: 'Idinga I-akhawunti', am: 'ሂሳብ ያስፈልጋል', af: 'Benodig Rekening' }],
        ['Account Sent', { es: 'Cuenta Enviada', fr: 'Compte Envoyé', de: 'Konto Gesendet', ar: 'تم إرسال الحساب', sw: 'Akaunti Imetumwa', ha: 'An Aika Asusu', yo: 'Ti Fi Àkọọ́lẹ̀ Ránṣẹ́', zu: 'I-akhawunti Ithunyelwe', am: 'ሂሳብ ተልኳል', af: 'Rekening Gestuur' }],
        ['Client Marked Sent', { es: 'Cliente Marcó Enviado', fr: 'Paiement Signalé Envoyé', de: 'Vom Kunden Gesendet', ar: 'أبلغ العميل بالإرسال', sw: 'Mteja Alisema Ametuma', ha: 'Abokin Ciniki Ya Aika', yo: 'Olùgbà Ti Fi Ránṣẹ́', zu: 'Ikhasimende Lithumele', am: 'ደንበኛው እንደላከ አመልክቷል', af: 'Kliënt Het Gestuur' }],
        ['Send Payment Account Details', { es: 'Enviar Datos de Cuenta de Pago', fr: 'Envoyer les Coordonnées de Paiement', de: 'Zahlungskontodaten Senden', ar: 'إرسال بيانات حساب الدفع', sw: 'Tuma Maelezo ya Akaunti', ha: 'Aika Bayanan Asusun Biya', yo: 'Fi Àlàyé Àkọọ́lẹ̀ Ránṣẹ́', zu: 'Thumela Imininingwane Ye-akhawunti', am: 'የክፍያ ሂሳብ መረጃ ላክ', af: 'Stuur Betaalrekening Besonderhede' }],
        ['Payment Account Number / Handle (where the client sends payment)', { es: 'Número de Cuenta / Usuario de Pago (donde el cliente envía el pago)', fr: 'Numéro de Compte / Identifiant (où le client paie)', de: 'Kontonummer / Handle (wohin der Kunde zahlt)', ar: 'رقم الحساب / المعرّف (حيث يرسل العميل الدفع)', sw: 'Namba ya Akaunti / Mtumiaji (mahali pa kulipia)', ha: 'Lambar Asusu / Shaidar Biya', yo: 'Nọ́mbà Àkọọ́lẹ̀ Ìsanwó', zu: 'Inombolo Ye-akhawunti Yokukhokha', am: 'የክፍያ ሂሳብ ቁጥር / አድራሻ', af: 'Betaalrekeningnommer / Gebruikersnaam' }],
        ['Account number, $Cashtag, $ChimeSign, or PayPal email', { es: 'Número de cuenta, $Cashtag, $ChimeSign o correo de PayPal', fr: 'Numéro de compte, $Cashtag, $ChimeSign ou e-mail PayPal', de: 'Kontonummer, $Cashtag, $ChimeSign oder PayPal-E-Mail', ar: 'رقم الحساب أو $Cashtag أو بريد PayPal', sw: 'Namba ya akaunti, $Cashtag, au barua pepe ya PayPal', ha: 'Lambar asusu, $Cashtag, ko imel na PayPal', yo: 'Nọ́mbà àkọọ́lẹ̀, $Cashtag, tàbí ìmeèlì PayPal', zu: 'Inombolo ye-akhawunti, $Cashtag, noma i-imeyili ye-PayPal', am: 'የሂሳብ ቁጥር፣ $Cashtag ወይም የ PayPal ኢሜይል', af: 'Rekeningnommer, $Cashtag, $ChimeSign of PayPal e-pos' }],
        ['Instructions for client (e.g. include APP code)', { es: 'Instrucciones para el cliente (ej. incluir código APP)', fr: 'Instructions pour le client (ex. indiquer le code APP)', de: 'Hinweise für den Kunden (z. B. APP-Code angeben)', ar: 'تعليمات للعميل (مثل كتابة رمز الطلب)', sw: 'Maelekezo kwa mteja (mf. weka namba ya APP)', ha: 'Umarni ga abokin ciniki', yo: 'Ìtọ́sọ́nà fún olùgbà', zu: 'Imiyalelo yekhasimende', am: 'ለደንበኛው መመሪያ (ለምሳሌ የ APP ኮድ)', af: 'Instruksies vir kliënt (bv. sluit APP-kode in)' }],
        ['Send Account to Client', { es: 'Enviar Cuenta al Cliente', fr: 'Envoyer au Client', de: 'Konto an Kunden Senden', ar: 'إرسال الحساب للعميل', sw: 'Tuma kwa Mteja', ha: 'Aika Zuwa ga Abokin Ciniki', yo: 'Fi Ránṣẹ́ sí Olùgbà', zu: 'Thumela Kukhasimende', am: 'ሂሳቡን ለደንበኛው ላክ', af: 'Stuur Rekening Na Kliënt' }],
        ['Update & Resend Account', { es: 'Actualizar y Reenviar Cuenta', fr: 'Mettre à Jour et Renvoyer', de: 'Aktualisieren & Erneut Senden', ar: 'تحديث وإعادة الإرسال', sw: 'Sasisha na Tuma Tena', ha: 'Sabunta kuma Sake Aika', yo: 'Ṣàtúnṣe kí o Tún Ránṣẹ́', zu: 'Buyekeza Futhi Uthumele', am: 'አዘምን እና ዳግም ላክ', af: 'Dateer Op & Stuur Weer' }],
        ['Confirm Payment Received & Mark Rehomed', { es: 'Confirmar Pago Recibido y Marcar Reubicado', fr: 'Confirmer Paiement Reçu & Réadopté', de: 'Zahlung Bestätigen & Vermittelt Markieren', ar: 'تأكيد استلام الدفع وتوطين الكلب', sw: 'Thibitisha Malipo Yamepokelewa', ha: 'Tabbatar An Karɓi Biya', yo: 'Fọwọ́sí Ìsanwó Tí A Gba', zu: 'Qinisekisa Inkokhelo Etholiwe', am: 'ክፍያ መድረሱን አረጋግጥ', af: 'Bevestig Betaling Ontvang & Merk Hervestig' }],
        ['View Full Application', { es: 'Ver Solicitud Completa', fr: 'Voir la Demande Complète', de: 'Vollständigen Antrag Ansehen', ar: 'عرض الطلب بالكامل', sw: 'Tazama Ombi Kamili', ha: 'Duba Cikakkiyar Bukata', yo: 'Wo Ìbéèrè Kíkún', zu: 'Buka Isicelo Esiphelele', am: 'ሙሉ ማመልከቻውን ይመልከቱ', af: 'Sien Volledige Aansoek' }],
        ['Paid', { es: 'Pagado', fr: 'Payé', de: 'Bezahlt', ar: 'مدفوع', sw: 'Imelipwa', ha: 'An Biya', yo: 'Ti Sanwó', zu: 'Kukhokhiwe', am: 'ተከፍሏል', af: 'Betaal' }],
        ['Applicant Information', { es: 'Información del Solicitante', fr: 'Informations du Demandeur', de: 'Bewerberdaten', ar: 'معلومات المتقدم', sw: 'Taarifa za Mwombaji', ha: 'Bayanan Mai Nema', yo: 'Àlàyé Olùbéèrè', zu: 'Imininingwane Yomfakisicelo', am: 'የአመልካች መረጃ', af: 'Aansoekerinligting' }],
        ['Home type', { es: 'Tipo de hogar', fr: 'Type de logement', de: 'Wohntyp', ar: 'نوع السكن', sw: 'Aina ya makazi', ha: 'Nau\'in gida', yo: 'Irú ilé', zu: 'Uhlobo lwekhaya', am: 'የቤት ዓይነት', af: 'Tipe woning' }],
        ['Submitted', { es: 'Enviado', fr: 'Soumis', de: 'Eingereicht', ar: 'تاريخ التقديم', sw: 'Imetumwa', ha: 'An Aika', yo: 'Ti Fi Ránṣẹ́', zu: 'Kuthunyelwe', am: 'የገባበት ቀን', af: 'Ingedien' }],
        ['Why They Want To Adopt', { es: 'Por Qué Desea Adoptar', fr: 'Pourquoi Souhaite-t-il Adopter', de: 'Adoptionsmotiv', ar: 'سبب الرغبة في التبني', sw: 'Sababu ya Kuasili', ha: 'Dalilin Riko', yo: 'Ìdí Ìgbà-sílé', zu: 'Isizathu Sokufuna Ukuthatha', am: 'የጉዲፈቻ ምክንያት', af: 'Waarom Hulle Wil Aanneem' }],
        ['Approved — waiting for adopter payment.', { es: 'Aprobada — esperando el pago del adoptante.', fr: 'Approuvée — en attente du paiement de l\'adoptant.', de: 'Genehmigt — Warten auf Zahlung.', ar: 'تمت الموافقة — بانتظار الدفع.', sw: 'Imeidhinishwa — inasubiri malipo.', ha: 'An amince — ana jiran biya.', yo: 'Ti fọwọ́sí — ń retí ìsanwó.', zu: 'Kuvunyiwe — kulindwe inkokhelo.', am: 'ጸድቋል — ክፍያ በመጠበቅ ላይ።', af: 'Goedgekeur — wag op betaling.' }],
        ['Payment confirmed — ready for handover.', { es: 'Pago confirmado — listo para entrega.', fr: 'Paiement confirmé — prêt pour la remise.', de: 'Zahlung bestätigt — bereit zur Übergabe.', ar: 'تم تأكيد الدفع — جاهز للتسليم.', sw: 'Malipo yamethibitishwa.', ha: 'An tabbatar da biya.', yo: 'Ìsanwó ti fọwọ́sí.', zu: 'Inkokhelo iqinisekisiwe.', am: 'ክፍያ ተረጋግጧል።', af: 'Betaling bevestig — gereed vir oorhandiging.' }],
        ['Currently under review by your sanctuary.', { es: 'Actualmente en revisión por tu refugio.', fr: 'Actuellement en cours d\'examen par votre refuge.', de: 'Derzeit in Prüfung durch Ihr Zentrum.', ar: 'قيد المراجعة حالياً.', sw: 'Inakaguliwa kwa sasa.', ha: 'Ana dubawa yanzu.', yo: 'Lábẹ́ àyẹ̀wò lọ́wọ́lọ́wọ́.', zu: 'Iyabuyekezwa njengamanje.', am: 'በአሁኑ ጊዜ በግምገማ ላይ ነው።', af: 'Tans onder hersiening deur jou skuiling.' }],
        ['Completed and dog handed over.', { es: 'Completada y perro entregado.', fr: 'Terminée et chien remis.', de: 'Abgeschlossen und übergeben.', ar: 'مكتمل وتم تسليم الكلب.', sw: 'Imekamilika na mbwa amekabidhiwa.', ha: 'An kammala kuma an miƙa kare.', yo: 'Ti parí a sì ti fi ajá lé lọ́wọ́.', zu: 'Kuqediwe futhi inja idluliselwe.', am: 'ተጠናቋል እና ውሻው ተሰጥቷል።', af: 'Voltooi en hond oorhandig.' }],
        ['Waiting for your review and decision.', { es: 'Esperando tu revisión y decisión.', fr: 'En attente de votre examen et décision.', de: 'Wartet auf Ihre Prüfung und Entscheidung.', ar: 'في انتظار مراجعتك وقرارك.', sw: 'Inasubiri ukaguzi na uamuzi wako.', ha: 'Ana jiran dubawa da shawararka.', yo: 'Ń retí àyẹ̀wò àti ìpinnu rẹ.', zu: 'Kulindwe isinqumo sakho.', am: 'የእርስዎን ግምገማ በመጠበቅ ላይ።', af: 'Wag op jou hersiening en besluit.' }],

        // Auth Pages, Modals & Common Controls
        ['Return to Home Page', { es: 'Volver al Inicio', fr: 'Retour à l\'Accueil', de: 'Zurück zur Startseite', ar: 'العودة للرئيسية', sw: 'Rudi Nyumbani', ha: 'Koma Gida', yo: 'Padà sí Ilé', zu: 'Buyela Ekhaya', am: 'ወደ ዋናው ገጽ ተመለስ', af: 'Keer Terug Na Tuisblad' }],
        ['Welcome Back', { es: 'Bienvenido de Nuevo', fr: 'Bon Retour', de: 'Willkommen Zurück', ar: 'مرحباً بعودتك', sw: 'Karibu Tena', ha: 'Barka Da Dawowa', yo: 'Káàbọ̀ Padà', zu: 'Siyakwamukela Futhi', am: 'እንኳን በደህና ተመለሱ', af: 'Welkom Terug' }],
        ['Login', { es: 'Iniciar Sesión', fr: 'Connexion', de: 'Anmelden', ar: 'تسجيل الدخول', sw: 'Ingia', ha: 'Shiga', yo: 'Wọlé', zu: 'Ngena', am: 'ግባ', af: 'Teken In' }],
        ['Sign in to access your adoption applications and explore dogs.', { es: 'Inicia sesión para ver tus solicitudes y explorar perros.', fr: 'Connectez-vous pour accéder à vos demandes et explorer les chiens.', de: 'Melden Sie sich an, um Ihre Anträge zu sehen und Hunde zu entdecken.', ar: 'سجل الدخول للوصول إلى طلبات التبني واستكشاف الكلاب.', sw: 'Ingia ili kuona maombi yako ya uasili.', ha: 'Shiga don duba bukatun riko.', yo: 'Wọlé láti wo àwọn ìbéèrè rẹ.', zu: 'Ngena ukuze ubone izicelo zakho.', am: 'ማመልከቻዎችዎን ለማየት ይግቡ።', af: 'Teken in om jou aansoeke te sien en honde te verken.' }],
        ['Email Address', { es: 'Correo Electrónico', fr: 'Adresse E-mail', de: 'E-Mail-Adresse', ar: 'البريد الإلكتروني', sw: 'Barua Pepe', ha: 'Adireshin Imel', yo: 'Àdírẹ́sì Ìmeèlì', zu: 'Ikheli Le-imeyili', am: 'የኢሜይል አድራሻ', af: 'E-posadres' }],
        ['Password', { es: 'Contraseña', fr: 'Mot de Passe', de: 'Passwort', ar: 'كلمة المرور', sw: 'Nenosiri', ha: 'Kalmar Sirri', yo: 'Ọ̀rọ̀ Aṣínà', zu: 'Iphasiwedi', am: 'የይለፍ ቃል', af: 'Wagwoord' }],
        ['Remember me', { es: 'Recordarme', fr: 'Se souvenir de moi', de: 'Angemeldet bleiben', ar: 'تذكرني', sw: 'Nikumbuke', ha: 'Tuna ni', yo: 'Rántí mi', zu: 'Ngikhumbule', am: 'አስታውሰኝ', af: 'Onthou my' }],
        ['Or continue with', { es: 'O continuar con', fr: 'Ou continuer avec', de: 'Oder weiter mit', ar: 'أو تابع باستخدام', sw: 'Au endelea na', ha: 'Ko ci gaba da', yo: 'Tàbí tẹ̀síwájú pẹ̀lú', zu: 'Noma qhubeka nge', am: 'ወይም በዚህ ይቀጥሉ', af: 'Of gaan voort met' }],
        ['Login with Google', { es: 'Iniciar con Google', fr: 'Continuer avec Google', de: 'Mit Google anmelden', ar: 'الدخول عبر Google', sw: 'Ingia na Google', ha: 'Shiga da Google', yo: 'Wọlé pẹ̀lú Google', zu: 'Ngena nge-Google', am: 'በ Google ይግቡ', af: 'Teken in met Google' }],
        ['Login with Facebook', { es: 'Iniciar con Facebook', fr: 'Continuer avec Facebook', de: 'Mit Facebook anmelden', ar: 'الدخول عبر Facebook', sw: 'Ingia na Facebook', ha: 'Shiga da Facebook', yo: 'Wọlé pẹ̀lú Facebook', zu: 'Ngena nge-Facebook', am: 'በ Facebook ይግቡ', af: 'Teken in met Facebook' }],
        ['Don\'t have an account?', { es: '¿No tienes una cuenta?', fr: 'Pas encore de compte ?', de: 'Noch kein Konto?', ar: 'ليس لديك حساب؟', sw: 'Huna akaunti?', ha: 'Ba ka da asusu?', yo: 'Ṣé o kò tíì ní àkọọ́lẹ̀?', zu: 'Awunayo i-akhawunti?', am: 'መለያ የለዎትም?', af: 'Het jy nie \'n rekening nie?' }],
        ['Create one here →', { es: 'Crea una aquí →', fr: 'Créez-en un ici →', de: 'Hier erstellen →', ar: 'أنشئ حساباً هنا →', sw: 'Fungua hapa →', ha: 'Buɗe anan →', yo: 'Ṣẹ̀dá ọ̀kan níhìn-ín →', zu: 'Yidale lapha →', am: 'እዚህ ይፍጠሩ →', af: 'Skep een hier →' }],
        ['Already have an account?', { es: '¿Ya tienes una cuenta?', fr: 'Vous avez déjà un compte ?', de: 'Bereits ein Konto?', ar: 'لديك حساب بالفعل؟', sw: 'Tayari una akaunti?', ha: 'Kana da asusu?', yo: 'Ṣé o ti ní àkọọ́lẹ̀?', zu: 'Usunayo i-akhawunti?', am: 'መለያ አለዎት?', af: 'Het jy reeds \'n rekening?' }],
        ['Log In here →', { es: 'Inicia sesión aquí →', fr: 'Connectez-vous ici →', de: 'Hier anmelden →', ar: 'سجل الدخول هنا →', sw: 'Ingia hapa →', ha: 'Shiga anan →', yo: 'Wọlé níhìn-ín →', zu: 'Ngena lapha →', am: 'እዚህ ይግቡ →', af: 'Teken hier in →' }],
        ['Full Name', { es: 'Nombre Completo', fr: 'Nom Complet', de: 'Vollständiger Name', ar: 'الاسم الكامل', sw: 'Jina Kamili', ha: 'Cikakken Suna', yo: 'Orúkọ Kíkún', zu: 'Igama Eliphelele', am: 'ሙሉ ስም', af: 'Volle Naam' }],
        ['Confirm', { es: 'Confirmar', fr: 'Confirmer', de: 'Bestätigen', ar: 'تأكيد', sw: 'Thibitisha', ha: 'Tabbatar', yo: 'Ìfọwọ́sowọ́pọ̀', zu: 'Qinisekisa', am: 'አረጋግጥ', af: 'Bevestig' }],
        ['Listed Dogs', { es: 'Perros Publicados', fr: 'Chiens Publiés', de: 'Eingestellte Hunde', ar: 'الكلاب المعروضة', sw: 'Mbwa Walioorodheshwa', ha: 'Karnukan da Aka Saka', yo: 'Àwọn Ajá Tí A Kọ Sílẹ̀', zu: 'Izinja Ezifakiwe', am: 'የተዘረዘሩ ውሾች', af: 'Gelysde Honde' }],
        ['Adoption Applications', { es: 'Solicitudes de Adopción', fr: 'Demandes d\'Adoption', de: 'Adoptionsanträge', ar: 'طلبات التبني', sw: 'Maombi ya Uasili', ha: 'Bukatun Riko', yo: 'Àwọn Ìbéèrè Ìgbà-sílé', zu: 'Izicelo Zokuthatha', am: 'የጉዲፈቻ ማመልከቻዎች', af: 'Aannemingsaansoeke' }],
        ['Users', { es: 'Usuarios', fr: 'Utilisateurs', de: 'Benutzer', ar: 'المستخدمون', sw: 'Watumiaji', ha: 'Masu Amfani', yo: 'Àwọn Olùmúlò', zu: 'Abasebenzisi', am: 'ተጠቃሚዎች', af: 'Gebruikers' }],
        ['Activity Logs', { es: 'Registros de Actividad', fr: 'Journal d\'Activité', de: 'Aktivitätsprotokoll', ar: 'سجل النشاط', sw: 'Kumbukumbu za Shughuli', ha: 'Tarihin Aiki', yo: 'Àkọsílẹ̀ Iṣẹ́', zu: 'Amarekhodi Emisebenzi', am: 'የእንቅስቃሴ መዝገቦች', af: 'Aktiwiteitslogboeke' }],
        ['+ Add a New Dog', { es: '+ Añadir Nuevo Perro', fr: '+ Ajouter un Chien', de: '+ Neuen Hund Hinzufügen', ar: '+ إضافة كلب جديد', sw: '+ Ongeza Mbwa Mpya', ha: '+ Ƙara Sabon Kare', yo: '+ Fi Ajá Tuntun Kún', zu: '+ Faka Inja Entsha', am: '+ አዲስ ውሻ ጨምር', af: '+ Voeg Nuwe Hond By' }],
        ['Add a New Dog', { es: 'Añadir Nuevo Perro', fr: 'Ajouter un Nouveau Chien', de: 'Neuen Hund Hinzufügen', ar: 'إضافة كلب جديد', sw: 'Ongeza Mbwa Mpya', ha: 'Ƙara Sabon Kare', yo: 'Fi Ajá Tuntun Kún', zu: 'Faka Inja Entsha', am: 'አዲስ ውሻ ጨምር', af: 'Voeg Nuwe Hond By' }],
        ['Save Dog', { es: 'Guardar Perro', fr: 'Enregistrer le Chien', de: 'Hund Speichern', ar: 'حفظ الكلب', sw: 'Hifadhi Mbwa', ha: 'Ajiye Kare', yo: 'Fipamọ́ Ajá', zu: 'Gcina Inja', am: 'ውሻውን አስቀምጥ', af: 'Stoor Hond' }],
        ['Cancel', { es: 'Cancelar', fr: 'Annuler', de: 'Abbrechen', ar: 'إلغاء', sw: 'Ghairi', ha: 'Soke', yo: 'Fagilé', zu: 'Khansela', am: 'ሰርዝ', af: 'Kanselleer' }],
        ['Modify', { es: 'Editar', fr: 'Modifier', de: 'Bearbeiten', ar: 'تعديل', sw: 'Hariri', ha: 'Gyara', yo: 'Ṣàtúnṣe', zu: 'Hlela', am: 'አስተካክል', af: 'Wysig' }],
        ['Delete', { es: 'Eliminar', fr: 'Supprimer', de: 'Löschen', ar: 'حذف', sw: 'Futa', ha: 'Share', yo: 'Pa Rẹ́', zu: 'Susa', am: 'አጥፋ', af: 'Verwyder' }],
        ['Delete Dog', { es: 'Eliminar Perro', fr: 'Supprimer le Chien', de: 'Hund Löschen', ar: 'حذف الكلب', sw: 'Futa Mbwa', ha: 'Share Kare', yo: 'Pa Ajá Rẹ́', zu: 'Susa Inja', am: 'ውሻውን አጥፋ', af: 'Verwyder Hond' }],
        ['Back to Dashboard', { es: 'Volver al Panel', fr: 'Retour au Tableau de Bord', de: 'Zurück zum Dashboard', ar: 'العودة إلى لوحة التحكم', sw: 'Rudi kwenye Dashibodi', ha: 'Koma Allon Kulawa', yo: 'Padà sí Pátákò', zu: 'Buyela Kudeshibhodi', am: 'ወደ ዳሽቦርድ ተመለስ', af: 'Terug Na Paneel' }],
        ['Back to My Applications', { es: 'Volver a Mis Solicitudes', fr: 'Retour à Mes Demandes', de: 'Zurück zu Meinen Anträgen', ar: 'العودة إلى طلباتي', sw: 'Rudi kwenye Maombi Yangu', ha: 'Koma ga Bukatuna', yo: 'Padà sí Àwọn Ìbéèrè Mi', zu: 'Buyela Ezicelweni Zami', am: 'ወደ ማመልከቻዎቼ ተመለስ', af: 'Terug Na My Aansoeke' }],
        ['Application Details', { es: 'Detalles de la Solicitud', fr: 'Détails de la Demande', de: 'Antragsdetails', ar: 'تفاصيل الطلب', sw: 'Maelezo ya Ombi', ha: 'Cikakken Bayanin Bukata', yo: 'Àlàyé Ìbéèrè', zu: 'Imininingwane Yesicelo', am: 'የማመልከቻ ዝርዝር', af: 'Aansoekbesonderhede' }],
        ['Clear Read', { es: 'Limpiar Leídas', fr: 'Effacer les Lues', de: 'Gelesene Leeren', ar: 'مسح المقروءة', sw: 'Futa Zilizosomwa', ha: 'Share Karantattu', yo: 'Kó Tí A Ti Kà Kúrò', zu: 'Sula Ezifundiwe', am: 'የተነበቡትን አጽዳ', af: 'Maak Geleestes Skoon' }],
        ['Edit Profile', { es: 'Editar Perfil', fr: 'Modifier le Profil', de: 'Profil Bearbeiten', ar: 'تعديل الملف الشخصي', sw: 'Hariri Wasifu', ha: 'Gyara Bayani', yo: 'Ṣàtúnṣe Pẹ́ẹ̀lì', zu: 'Hlela Iphrofayela', am: 'መገለጫ አስተካክል', af: 'Wysig Profiel' }],
        ['Save Profile Settings', { es: 'Guardar Cambios', fr: 'Enregistrer le Profil', de: 'Einstellungen Speichern', ar: 'حفظ الإعدادات', sw: 'Hifadhi Mipangilio', ha: 'Ajiye Saituna', yo: 'Fipamọ́ Àtòjọ', zu: 'Gcina Izilungiselelo', am: 'ቅንብሮችን አስቀምጥ', af: 'Stoor Instellings' }],
        ['View your sanctuary credentials and update your personal contact details.', { es: 'Consulta tus credenciales y actualiza tus datos de contacto.', fr: 'Consultez vos identifiants et mettez à jour vos coordonnées.', de: 'Sehen Sie Ihre Zugangsdaten und aktualisieren Sie Ihre Kontaktdaten.', ar: 'اعرض بياناتك وحدّث معلومات الاتصال الخاصة بك.', sw: 'Tazama na usasishe maelezo yako ya mawasiliano.', ha: 'Duba kuma sabunta bayanan tuntuɓarka.', yo: 'Wo àti ṣàtúnṣe àlàyé ìbánisọ̀rọ̀ rẹ.', zu: 'Buka futhi ubuyekeze imininingwane yakho.', am: 'የመገለጫ መረጃዎን ይመልከቱ እና ያዘምኑ።', af: 'Bekyk jou geloofsbriewe en dateer jou kontakbesonderhede op.' }],
        ['Approve Application', { es: 'Aprobar Solicitud', fr: 'Approuver la Demande', de: 'Antrag Genehmigen', ar: 'الموافقة على الطلب', sw: 'Idhinisha Ombi', ha: 'Amince da Bukata', yo: 'Fọwọ́sí Ìbéèrè', zu: 'Vumela Isicelo', am: 'ማመልከቻውን አጽድቅ', af: 'Keur Aansoek Goed' }],
        ['Reject Application', { es: 'Rechazar Solicitud', fr: 'Refuser la Demande', de: 'Antrag Ablehnen', ar: 'رفض الطلب', sw: 'Kataa Ombi', ha: 'Ƙi Bukata', yo: 'Kọ Ìbéèrè', zu: 'Nqaba Isicelo', am: 'ማመልከቻውን ውድቅ አድርግ', af: 'Keur Aansoek Af' }],
        ['Mark Under Review', { es: 'Marcar en Revisión', fr: 'Mettre en Examen', de: 'In Prüfung Setzen', ar: 'وضع قيد المراجعة', sw: 'Weka Chini ya Ukaguzi', ha: 'Sanya Cikin Bincike', yo: 'Ṣààmì Lábẹ́ Àyẹ̀wò', zu: 'Phawula Njengokuhlolwa', am: 'በግምገማ ላይ አድርግ', af: 'Merk Onder Hersiening' }],
        ['Complete Handover', { es: 'Completar Entrega', fr: 'Finaliser la Remise', de: 'Übergabe Abschließen', ar: 'إتمام التسليم', sw: 'Kamilisha Kukabidhi', ha: 'Kammala Miƙawa', yo: 'Parí Ìfihàn', zu: 'Qedela Ukudlulisela', am: 'ርክክብ አጠናቅቅ', af: 'Voltooi Oorhandiging' }],
        ['Back to Dogs', { es: 'Volver a Perros', fr: 'Retour aux Chiens', de: 'Zurück zu Hunden', ar: 'العودة إلى الكلاب', sw: 'Rudi kwa Mbwa', ha: 'Koma ga Karnuka', yo: 'Padà sí Àwọn Ajá', zu: 'Buyela Ezinjeni', am: 'ወደ ውሾች ተመለስ', af: 'Terug Na Honde' }],
        ['Adoption Application', { es: 'Solicitud de Adopción', fr: 'Demande d\'Adoption', de: 'Adoptionsantrag', ar: 'طلب تبني', sw: 'Ombi la Uasili', ha: 'Bukatar Riko', yo: 'Ìbéèrè Ìgbà-sílé', zu: 'Isicelo Sokuthatha', am: 'የጉዲፈቻ ማመልከቻ', af: 'Aannemingsaansoek' }],
        ['Submit Adoption Application', { es: 'Enviar Solicitud de Adopción', fr: 'Envoyer la Demande d\'Adoption', de: 'Adoptionsantrag Absenden', ar: 'إرسال طلب التبني', sw: 'Tuma Ombi la Uasili', ha: 'Aika Bukatar Riko', yo: 'Fi Ìbéèrè Ránṣẹ́', zu: 'Thumela Isicelo Sokuthatha', am: 'የጉዲፈቻ ማመልከቻ ላክ', af: 'Dien Aannemingsaansoek In' }],
        ['No unread notifications', { es: 'No hay notificaciones sin leer', fr: 'Aucune notification non lue', de: 'Keine ungelesenen Benachrichtigungen', ar: 'لا توجد إشعارات غير مقروءة', sw: 'Hakuna arifa ambazo hazijasomwa', ha: 'Babu sabbin sanarwa', yo: 'Kò sí ìfitọ́nilétí tuntun', zu: 'Azikho izaziso ezingafundiwe', am: 'ምንም ያልተነበበ ማሳወቂያ የለም', af: 'Geen ongeleesde kennisgewings nie' }],
        ['Newly added dogs and adoption updates from the database will appear here automatically.', { es: 'Los nuevos perros y actualizaciones aparecerán aquí automáticamente.', fr: 'Les nouveaux chiens et mises à jour d\'adoption apparaîtront ici automatiquement.', de: 'Neue Hunde und Antragsaktualisierungen erscheinen hier automatisch.', ar: 'ستظهر الكلاب المضافة حديثاً وتحديثات التبني هنا تلقائياً.', sw: 'Mbwa wapya na taarifa za uasili zitaonekana hapa kiotomatiki.', ha: 'Sabbin karnuka da sanarwa za su bayyana anan.', yo: 'Àwọn ajá tuntun àti ìfitọ́nilétí yóò hàn níhìn-ín.', zu: 'Izinja ezintsha nezaziso zizovela lapha.', am: 'አዲስ የገቡ ውሾች እና የጉዲፈቻ ዝማኔዎች እዚህ በራስ-ሰር ይታያሉ።', af: 'Nuut bygevoegde honde en opdaterings sal outomaties hier verskyn.' }],
        ['Browse Dogs →', { es: 'Explorar Perros →', fr: 'Parcourir les Chiens →', de: 'Hunde Durchsuchen →', ar: 'تصفح الكلاب →', sw: 'Vinjari Mbwa →', ha: 'Duba Karnuka →', yo: 'Ṣàwárí Ajá →', zu: 'Bhrawuza Izinja →', am: 'ውሾችን ይመልከቱ →', af: 'Blaai Honde →' }],
        ['All Users', { es: 'Todos los Usuarios', fr: 'Tous les Utilisateurs', de: 'Alle Benutzer', ar: 'جميع المستخدمين', sw: 'Watumiaji Wote', ha: 'Duk Masu Amfani', yo: 'Gbogbo Olùmúlò', zu: 'Bonke Abasebenzisi', am: 'ሁሉም ተጠቃሚዎች', af: 'Alle Gebruikers' }],
        ['Clients', { es: 'Clientes', fr: 'Clients', de: 'Kunden', ar: 'العملاء', sw: 'Wateja', ha: 'Abokan Ciniki', yo: 'Àwọn Olùgbà', zu: 'Amakhasimende', am: 'ደንበኞች', af: 'Kliënte' }],
        ['Providers', { es: 'Refugios', fr: 'Refuges', de: 'Anbieter', ar: 'الموفرون', sw: 'Watoa Huduma', ha: 'Masu Bayarwa', yo: 'Àwọn Olùpèsè', zu: 'Abahlinzeki', am: 'አቅራቢዎች', af: 'Verskaffers' }],
        ['Admins', { es: 'Administradores', fr: 'Administrateurs', de: 'Admins', ar: 'المشرفون', sw: 'Wasimamizi', ha: 'Masu Gudanarwa', yo: 'Àwọn Alákòóso', zu: 'Abalawuli', am: 'አስተዳዳሪዎች', af: 'Administrateurs' }],
        ['+ Add User', { es: '+ Añadir Usuario', fr: '+ Ajouter Utilisateur', de: '+ Benutzer Hinzufügen', ar: '+ إضافة مستخدم', sw: '+ Ongeza Mtumiaji', ha: '+ Ƙara Mai Amfani', yo: '+ Fi Olùmúlò Kún', zu: '+ Faka Umsebenzisi', am: '+ ተጠቃሚ ጨምር', af: '+ Voeg Gebruiker By' }],
        ['Create User', { es: 'Crear Usuario', fr: 'Créer l\'Utilisateur', de: 'Benutzer Erstellen', ar: 'إنشاء مستخدم', sw: 'Unda Mtumiaji', ha: 'Ƙirƙiri Mai Amfani', yo: 'Ṣẹ̀dá Olùmúlò', zu: 'Dala Umsebenzisi', am: 'ተጠቃሚ ፍጠር', af: 'Skep Gebruiker' }],
        ['Platform Activity Overview', { es: 'Resumen de Actividad de la Plataforma', fr: 'Aperçu de l\'Activité Plateforme', de: 'Plattform-Aktivitätsübersicht', ar: 'نظرة عامة على نشاط المنصة', sw: 'Muhtasari wa Shughuli za Jukwaa', ha: 'Taƙaitaccen Ayyukan Dandamali', yo: 'Àkópọ̀ Iṣẹ́ Pẹpẹ', zu: 'Ukubukezwa Kwemisebenzi', am: 'የመድረክ እንቅስቃሴ ማጠቃለያ', af: 'Platform Aktiwiteitsoorsig' }],
        ['Per Week', { es: 'Por Semana', fr: 'Par Semaine', de: 'Pro Woche', ar: 'أسبوعياً', sw: 'Kwa Wiki', ha: 'Kowane Mako', yo: 'Lọ́sẹ̀ọ̀sẹ̀', zu: 'Ngeviki', am: 'በሳምንት', af: 'Per Week' }],
        ['Per Month', { es: 'Por Mes', fr: 'Par Mois', de: 'Pro Monat', ar: 'شهرياً', sw: 'Kwa Mwezi', ha: 'Kowane Wata', yo: 'Lóṣooṣù', zu: 'Ngenyanga', am: 'በወር', af: 'Per Maand' }]
    ];

    const EXACT_MAP = new Map();
    for (const [enText, dict] of RAW_PHRASES) {
        EXACT_MAP.set(enText.replace(/\s+/g, ' ').trim().toLowerCase(), dict);
    }

    // Notice {1}, {2}, ... tokens avoid any collision with "$250" replacement values!
    const PATTERN_RULES = [
        {
            regex: /^good morning\s+(.+)$/i,
            dict: {
                es: 'BUENOS DÍAS {1}',
                fr: 'BONJOUR {1}',
                de: 'GUTEN MORGEN {1}',
                ar: 'صباح الخير {1}',
                sw: 'HABARI YA ASUBUHI {1}',
                ha: 'INA KWANA {1}',
                yo: 'E KÁÀRỌ̀ {1}',
                zu: 'SAWUBONA {1}',
                am: 'እንደምን አደሩ {1}',
                af: 'GOEIEMÔRE {1}'
            }
        },
        {
            regex: /^pay\s+\$([\d,]+)\s+via\s+(.+)$/i,
            dict: {
                es: 'Pagar ${1} vía {2}',
                fr: 'Payer ${1} via {2}',
                de: '${1} per {2} zahlen',
                ar: 'ادفع ${1} عبر {2}',
                sw: 'Lipa ${1} kupitia {2}',
                ha: 'Biya ${1} ta {2}',
                yo: 'San ${1} nípasẹ̀ {2}',
                zu: 'Khokha ${1} nge-{2}',
                am: '${1} በ{2} ይክፈሉ',
                af: 'Betaal ${1} via {2}'
            }
        },
        {
            regex: /^request payment account\s*\(\$([\d,]+)\)$/i,
            dict: {
                es: 'Solicitar Cuenta de Pago (${1})',
                fr: 'Demander Compte de Paiement (${1})',
                de: 'Zahlungskonto Anfordern (${1})',
                ar: 'طلب حساب الدفع (${1})',
                sw: 'Omba Akaunti ya Malipo (${1})',
                ha: 'Nemi Asusun Biya (${1})',
                yo: 'Béèrè Àkọọ́lẹ̀ Ìsanwó (${1})',
                zu: 'Cela I-akhawunti Yokukhokha (${1})',
                am: 'የክፍያ ሂሳብ ጠይቅ (${1})',
                af: 'Versoek Betaalrekening (${1})'
            }
        },
        {
            regex: /^confirmed\s*\((.+)\)$/i,
            dict: {
                es: 'Confirmado ({1})',
                fr: 'Confirmé ({1})',
                de: 'Bestätigt ({1})',
                ar: 'مؤكد ({1})',
                sw: 'Imethibitishwa ({1})',
                ha: 'An Tabbatar ({1})',
                yo: 'Ti Fọwọ́sí ({1})',
                zu: 'Kuqinisekisiwe ({1})',
                am: 'ተረጋግጧል ({1})',
                af: 'Bevestig ({1})'
            }
        },
        {
            regex: /^payment marked as sent\s*\((.+)\)$/i,
            dict: {
                es: 'Pago Marcado como Enviado ({1})',
                fr: 'Paiement Signalé Envoyé ({1})',
                de: 'Zahlung Als Gesendet Markiert ({1})',
                ar: 'تم تحديد الدفع كمرسل ({1})',
                sw: 'Malipo Yametumwa ({1})',
                ha: 'An Aika Biya ({1})',
                yo: 'Ìsanwó Ti Ránṣẹ́ ({1})',
                zu: 'Inkokhelo Ithunyelwe ({1})',
                am: 'ክፍያው ተልኳል ({1})',
                af: 'Betaling Gemerk as Gestuur ({1})'
            }
        },
        {
            regex: /^client wants to pay via\s+(.+)$/i,
            dict: {
                es: 'El cliente desea pagar vía {1}',
                fr: 'Le client souhaite payer via {1}',
                de: 'Kunde möchte per {1} zahlen',
                ar: 'يرغب العميل في الدفع عبر {1}',
                sw: 'Mteja anataka kulipa kupitia {1}',
                ha: 'Abokin ciniki yana son biya ta {1}',
                yo: 'Olùgbà fẹ́ sanwó nípasẹ̀ {1}',
                zu: 'Ikhasimende lifuna ukukhokha nge-{1}',
                am: 'ደንበኛው በ{1} መክፈል ይፈልጋል',
                af: 'Kliënt wil via {1} betaal'
            }
        },
        {
            regex: /^requested:\s*(.+)$/i,
            dict: {
                es: 'Solicitado: {1}',
                fr: 'Demandé : {1}',
                de: 'Angefordert: {1}',
                ar: 'مطلوب: {1}',
                sw: 'Imeombwa: {1}',
                ha: 'An Nema: {1}',
                yo: 'Ìbéèrè: {1}',
                zu: 'Kuceliwe: {1}',
                am: 'የተጠየቀው: {1}',
                af: 'Aangevra: {1}'
            }
        },
        {
            regex: /^showing\s+(\d+)-(\d+)\s+of\s+(\d+)\s+dogs$/i,
            dict: {
                es: 'Mostrando {1}-{2} de {3} perros',
                fr: 'Affichage de {1} à {2} sur {3} chiens',
                de: 'Zeige {1}-{2} von {3} Hunden',
                ar: 'عرض {1}-{2} من أصل {3} كلاب',
                sw: 'Inaonyesha mbwa {1}-{2} kati ya {3}',
                ha: 'Ana nuna {1}-{2} cikin karnuka {3}',
                yo: 'Ń fi ajá {1}-{2} nínú {3} hàn',
                zu: 'Kuboniswa izinja ezingu-{1}-{2} kwezingu-{3}',
                am: 'ከ{3} ውሾች ውስጥ {1}-{2} በማሳየት ላይ',
                af: 'Wys {1}-{2} van {3} honde'
            }
        },
        {
            regex: /^(\d+)\s+dogs and registered people are stored in the database\.?$/i,
            dict: {
                es: '{1} perros y usuarios registrados guardados en la base de datos.',
                fr: '{1} chiens et utilisateurs inscrits dans la base de données.',
                de: '{1} Hunde und registrierte Nutzer in der Datenbank gespeichert.',
                ar: '{1} كلباً ومستخدماً مسجلاً في قاعدة البيانات.',
                sw: 'Mbwa {1} na watu waliosajiliwa wamehifadhiwa.',
                ha: 'Karnuka {1} da masu amfani a rumbun bayanai.',
                yo: 'Àwọn ajá {1} àti àwọn olùmúlò wà nínú dátà.',
                zu: 'Izinja ezingu-{1} nabasebenzisi kudathabheyisi.',
                am: '{1} ውሾች እና የተመዘገቡ ሰዎች በመረጃ ቋቱ ውስጥ ተቀምጠዋል።',
                af: '{1} honde en geregistreerde gebruikers in die databasis.'
            }
        },
        {
            regex: /^(\d+)\s+notifications?$/i,
            dict: {
                es: '{1} notificaciones',
                fr: '{1} notifications',
                de: '{1} Benachrichtigungen',
                ar: '{1} إشعارات',
                sw: 'Arifa {1}',
                ha: 'Sanarwa {1}',
                yo: 'Ìfitọ́nilétí {1}',
                zu: 'Izaziso ezingu-{1}',
                am: '{1} ማሳወቂያዎች',
                af: '{1} kennisgewings'
            }
        },
        {
            regex: /^your\s+(PayPal|Apple Pay|Chime|Cash App)\s+email(?:\s+or\s+phone)?\s*\(optional\)$/i,
            dict: {
                es: 'Tu correo o cuenta de {1} (opcional)',
                fr: 'Votre e-mail ou compte {1} (facultatif)',
                de: 'Ihre {1}-E-Mail oder Telefonnummer (optional)',
                ar: 'بريد أو حساب {1} الخاص بك (اختياري)',
                sw: 'Barua pepe au namba yako ya {1} (hiari)',
                ha: 'Imel ko lambar {1} naka (na zaɓi)',
                yo: 'Ìmeèlì tàbí nọ́mbà {1} rẹ (àṣàyàn)',
                zu: 'I-imeyili noma inombolo yakho ye-{1} (okuzithandela)',
                am: 'የእርስዎ የ{1} ኢሜይል ወይም ስልክ (አማራጭ)',
                af: 'Jou {1} e-pos of foon (opsioneel)'
            }
        },
        {
            regex: /^client reference\/handle:\s*(.*)$/i,
            dict: {
                es: 'Referencia/usuario del cliente: {1}',
                fr: 'Référence / identifiant client : {1}',
                de: 'Kundenreferenz/-handle: {1}',
                ar: 'مرجع / حساب العميل: {1}',
                sw: 'Rejea ya mteja: {1}',
                ha: 'Shaidar abokin ciniki: {1}',
                yo: 'Àmì olùgbà: {1}',
                zu: 'Inkomba yekhasimende: {1}',
                am: 'የደንበኛ መለያ: {1}',
                af: 'Kliëntverwysing / naam: {1}'
            }
        },
        {
            regex: /^(\d+)\s+clients\s*·\s*(\d+)\s+providers$/i,
            dict: {
                es: '{1} clientes · {2} refugios',
                fr: '{1} clients · {2} refuges',
                de: '{1} Kunden · {2} Anbieter',
                ar: '{1} عملاء · {2} موفرين',
                sw: 'Wateja {1} · Watoa huduma {2}',
                ha: 'Abokan ciniki {1} · Masu bayarwa {2}',
                yo: 'Olùgbà {1} · Olùpèsè {2}',
                zu: 'Amakhasimende {1} · Abahlinzeki {2}',
                am: '{1} ደንበኞች · {2} አቅራቢዎች',
                af: '{1} kliënte · {2} verskaffers'
            }
        }
    ];

    const originalTextMap = new WeakMap();
    const originalPlaceholderMap = new WeakMap();
    let currentLang = 'en';
    let observer = null;
    let isApplying = false;

    function getSavedState() {
        const keys = [STORAGE_KEY, 'client_dashboard_lang', 'provider_dashboard_lang', 'admin_dashboard_lang'];
        for (const key of keys) {
            try {
                const raw = localStorage.getItem(key);
                if (!raw) continue;
                const parsed = JSON.parse(raw);
                if (parsed && parsed.code && LANG_META[parsed.code]) {
                    return { ...LANG_META[parsed.code], label: LANG_META[parsed.code].label, flag: '🌐' };
                }
            } catch (e) {}
        }
        return { ...DEFAULT_META };
    }

    function saveState(meta) {
        const payload = JSON.stringify(meta);
        try {
            localStorage.setItem(STORAGE_KEY, payload);
            localStorage.setItem('client_dashboard_lang', payload);
            localStorage.setItem('provider_dashboard_lang', payload);
            localStorage.setItem('admin_dashboard_lang', payload);
        } catch (e) {}
    }

    function translateRawText(original, lang) {
        if (!original || lang === 'en') return original;
        const normalized = original.replace(/\s+/g, ' ').trim();
        if (!normalized) return original;

        const exact = EXACT_MAP.get(normalized.toLowerCase());
        if (exact && exact[lang]) {
            const lead = original.match(/^\s*/)?.[0] || '';
            const trail = original.match(/\s*$/)?.[0] || '';
            return lead + exact[lang] + trail;
        }

        for (const rule of PATTERN_RULES) {
            const match = normalized.match(rule.regex);
            if (match && rule.dict[lang]) {
                const replaced = rule.dict[lang].replace(/\{(\d+)\}/g, (_, n) => match[Number(n)] ?? '');
                const lead = original.match(/^\s*/)?.[0] || '';
                const trail = original.match(/\s*$/)?.[0] || '';
                return lead + replaced + trail;
            }
        }

        return original;
    }

    function shouldSkipNode(node) {
        const parent = node.parentElement;
        if (!parent) return true;
        if (parent.closest('script, style, noscript, code, pre, svg, [data-no-translate], #language-menu, #lang-dropdown, #current-lang-label, #current-lang-code, #current-lang-flag')) {
            return true;
        }
        return false;
    }

    function applyTranslationsToRoot(root, lang) {
        if (!root || isApplying) return;
        isApplying = true;
        try {
            const walker = document.createTreeWalker(root, NodeFilter.SHOW_TEXT);
            let node;
            while ((node = walker.nextNode())) {
                if (shouldSkipNode(node)) continue;
                if (!originalTextMap.has(node)) {
                    originalTextMap.set(node, node.nodeValue);
                }
                const sourceText = originalTextMap.get(node);
                const targetText = translateRawText(sourceText, lang);
                if (node.nodeValue !== targetText) {
                    node.nodeValue = targetText;
                }
            }

            const fields = root.querySelectorAll ? root.querySelectorAll('input[placeholder], textarea[placeholder]') : [];
            fields.forEach(el => {
                if (el.closest('[data-no-translate]')) return;
                if (!originalPlaceholderMap.has(el)) {
                    originalPlaceholderMap.set(el, el.getAttribute('placeholder') || '');
                }
                const sourcePh = originalPlaceholderMap.get(el);
                const targetPh = translateRawText(sourcePh, lang);
                if (el.getAttribute('placeholder') !== targetPh) {
                    el.setAttribute('placeholder', targetPh);
                }
            });
        } finally {
            isApplying = false;
        }
    }

    function updateToggleLabels(meta) {
        const currentLangLabel = document.getElementById('current-lang-label');
        if (currentLangLabel) {
            currentLangLabel.textContent = meta.display || LANG_META[meta.code]?.display || 'English (EN)';
        }
        const currentFlag = document.getElementById('current-lang-flag');
        if (currentFlag) {
            currentFlag.textContent = '🌐';
        }
        const currentCode = document.getElementById('current-lang-code');
        if (currentCode) {
            currentCode.textContent = meta.display || meta.label || meta.code.toUpperCase();
        }
    }

    function applyLanguage(code, customDisplay) {
        const info = LANG_META[code] || DEFAULT_META;
        const meta = {
            code: info.code,
            flag: '🌐',
            label: info.label,
            display: customDisplay || info.display
        };

        currentLang = meta.code;
        document.documentElement.lang = meta.code;
        document.documentElement.dir = meta.code === 'ar' ? 'rtl' : 'ltr';

        saveState(meta);
        updateToggleLabels(meta);
        if (document.body) {
            applyTranslationsToRoot(document.body, meta.code);
        }
    }

    window.setSiteLanguage = function (code, flagOrDisplay, maybeLabel) {
        const info = LANG_META[code] || DEFAULT_META;
        const display = (!maybeLabel && flagOrDisplay) ? flagOrDisplay : info.display;

        document.getElementById('language-menu')?.classList.add('hidden');
        document.getElementById('lang-dropdown')?.classList.add('hidden');

        applyLanguage(info.code, display);
    };

    window.setLanguage = function (code, displayLabel) {
        window.setSiteLanguage(code, displayLabel);
    };

    window.setDashboardLanguage = function (code, flag, label) {
        window.setSiteLanguage(code, flag, label);
    };

    window.setAdminDashboardLanguage = function (code, flag, label) {
        window.setSiteLanguage(code, flag, label);
    };

    function bootTranslator() {
        const saved = getSavedState();
        applyLanguage(saved.code, saved.display);

        if (!observer && document.body) {
            let scheduled = false;
            observer = new MutationObserver(() => {
                if (currentLang === 'en' || isApplying || scheduled) return;
                scheduled = true;
                requestAnimationFrame(() => {
                    scheduled = false;
                    applyTranslationsToRoot(document.body, currentLang);
                });
            });
            observer.observe(document.body, { childList: true, subtree: true });
        }
    }

    function getNavProgressBar() {
        let bar = document.getElementById('app-nav-progress');
        if (!bar && document.body) {
            bar = document.createElement('div');
            bar.id = 'app-nav-progress';
            document.body.appendChild(bar);
        }
        return bar;
    }

    function startNavProgress() {
        const bar = getNavProgressBar();
        if (!bar) return;
        bar.classList.add('is-active');
        bar.style.width = '28%';
        requestAnimationFrame(() => {
            bar.style.width = '78%';
        });
    }

    function resetNavProgress() {
        const bar = document.getElementById('app-nav-progress');
        if (!bar) return;
        bar.classList.remove('is-active');
        bar.style.width = '0%';
    }

    function bootNavigationPolish() {
        window.addEventListener('pageshow', resetNavProgress);

        document.addEventListener('click', function (e) {
            if (e.defaultPrevented || e.metaKey || e.ctrlKey || e.shiftKey || e.altKey || e.button !== 0) return;
            const anchor = e.target?.closest?.('a[href]');
            if (!anchor) return;
            const href = anchor.getAttribute('href') || '';
            if (!href || href.startsWith('#') || href.startsWith('javascript:') || anchor.hasAttribute('download') || anchor.target === '_blank') return;
            try {
                const url = new URL(anchor.href, window.location.origin);
                if (url.origin !== window.location.origin || url.href === window.location.href) return;
            } catch (err) {
                return;
            }
            startNavProgress();
        }, false);

        document.addEventListener('submit', function (e) {
            const form = e.target;
            if (!(form instanceof HTMLFormElement) || e.defaultPrevented) return;
            if (form.dataset.noAutoDisable === 'true') return;
            startNavProgress();
            const submitter = e.submitter || form.querySelector('button[type="submit"], button:not([type]), input[type="submit"]');
            if (submitter && !submitter.disabled) {
                submitter.dataset.submitting = 'true';
                submitter.style.opacity = '0.7';
                submitter.style.pointerEvents = 'none';
            }
        }, false);
    }

    if (document.body) {
        bootTranslator();
        bootNavigationPolish();
    } else {
        document.addEventListener('DOMContentLoaded', () => {
            bootTranslator();
            bootNavigationPolish();
        });
    }
})();
