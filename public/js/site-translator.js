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
        ['1-Time Link', { es: 'Enlace Único', fr: 'Lien Unique', de: 'Einmal-Link', ar: 'رابط لمرة واحدة', sw: 'Kiungo cha Mara Moja', ha: 'Hanyar Sau Ɗaya', yo: 'Ọ̀nà Ìgbà Kan', zu: 'Isixhumanisi Esisodwa', am: 'የአንድ ጊዜ አገናኝ', af: 'Eenmalige Skakel' }],
        ['Copy Link', { es: 'Copiar Enlace', fr: 'Copier le Lien', de: 'Link Kopieren', ar: 'نسخ الرابط', sw: 'Nakili Kiungo', ha: 'Kwafi Hanya', yo: 'Da Ọ̀nà Kọ', zu: 'Kopisha Isixhumanisi', am: 'አገናኝ ቅዳ', af: 'Kopieer Skakel' }],
        ['Create User', { es: 'Crear Usuario', fr: 'Créer l\'Utilisateur', de: 'Benutzer Erstellen', ar: 'إنشاء مستخدم', sw: 'Unda Mtumiaji', ha: 'Ƙirƙiri Mai Amfani', yo: 'Ṣẹ̀dá Olùmúlò', zu: 'Dala Umsebenzisi', am: 'ተጠቃሚ ፍጠር', af: 'Skep Gebruiker' }],
        ['Platform Activity Overview', { es: 'Resumen de Actividad de la Plataforma', fr: 'Aperçu de l\'Activité Plateforme', de: 'Plattform-Aktivitätsübersicht', ar: 'نظرة عامة على نشاط المنصة', sw: 'Muhtasari wa Shughuli za Jukwaa', ha: 'Taƙaitaccen Ayyukan Dandamali', yo: 'Àkópọ̀ Iṣẹ́ Pẹpẹ', zu: 'Ukubukezwa Kwemisebenzi', am: 'የመድረክ እንቅስቃሴ ማጠቃለያ', af: 'Platform Aktiwiteitsoorsig' }],
        ['Per Week', { es: 'Por Semana', fr: 'Par Semaine', de: 'Pro Woche', ar: 'أسبوعياً', sw: 'Kwa Wiki', ha: 'Kowane Mako', yo: 'Lọ́sẹ̀ọ̀sẹ̀', zu: 'Ngeviki', am: 'በሳምንት', af: 'Per Week' }],
        ['Per Month', { es: 'Por Mes', fr: 'Par Mois', de: 'Pro Monat', ar: 'شهرياً', sw: 'Kwa Mwezi', ha: 'Kowane Wata', yo: 'Lóṣooṣù', zu: 'Ngenyanga', am: 'በወር', af: 'Per Maand' }],

        // Auth Left Panels & Extra Auth Strings
        ['"A dog is the only thing on earth that loves you more than he loves himself."', { es: '"Un perro es lo único en la tierra que te ama más que a sí mismo."', fr: '« Un chien est la seule chose sur terre qui vous aime plus qu\'il ne s\'aime lui-même. »', de: '„Ein Hund ist das Einzige auf Erden, das dich mehr liebt als sich selbst.“', ar: '«الكلب هو الكائن الوحيد على وجه الأرض الذي يحبك أكثر مما يحب نفسه.»', sw: '"Mbwa ndiye kiumbe pekee duniani anayekupenda kuliko anavyojipenda."', ha: '"Kare ne kadai a duniya da ke sonka fiye da kansa."', yo: '"Ajá nìkan ni ohun tó wà láyé tí ó fẹ́ràn rẹ ju ara rẹ̀ lọ."', zu: '"Inja iyona kuphela into emhlabeni ekuthanda kakhulu kunokuzithanda yona."', am: '"ውሻ በምድር ላይ ከራሱ በላይ የሚወድህ ብቸኛው ፍጡር ነው።"', af: '"\'n Hond is die enigste ding op aarde wat jou meer liefhet as homself."' }],
        ['Log in to check your applications, manage listed dogs, or review rehoming messages.', { es: 'Inicia sesión para revisar tus solicitudes, gestionar perros publicados o ver mensajes de adopción.', fr: 'Connectez-vous pour suivre vos demandes, gérer vos chiens publiés ou consulter vos messages d\'adoption.', de: 'Melden Sie sich an, um Ihre Anträge zu prüfen, gelistete Hunde zu verwalten oder Nachrichten zu lesen.', ar: 'سجل الدخول لمتابعة طلباتك أو إدارة الكلاب المعروضة أو مراجعة رسائل التبني.', sw: 'Ingia ili kukagua maombi yako, kusimamia mbwa walioorodheshwa, au kusoma ujumbe.', ha: 'Shiga don duba bukatunka, sarrafa karnuka, ko karanta saƙonni.', yo: 'Wọlé láti ṣàyẹ̀wò àwọn ìbéèrè rẹ, ṣàkóso àwọn ajá, tàbí ka àwọn ìránṣẹ́.', zu: 'Ngena ukuze uhlole izicelo zakho, uphathe izinja, noma ufunde imilayezo.', am: 'ማመልከቻዎችዎን ለማየት፣ የተዘረዘሩ ውሾችን ለማስተዳደር ወይም መልእክቶችን ለማንበብ ይግቡ።', af: 'Teken in om jou aansoeke na te gaan, gelyste honde te bestuur of boodskappe te lees.' }],
        ['Forever Companions', { es: 'Compañeros Para Siempre', fr: 'Compagnons Pour la Vie', de: 'Gefährten Fürs Leben', ar: 'رفاق مدى الحياة', sw: 'Marafiki wa Kudumu', ha: 'Abokan Rayuwa', yo: 'Ọ̀rẹ́ Ayérayé', zu: 'Abangani Baphakade', am: 'የዕድሜ ልክ ጓደኞች', af: 'Lewenslange Metgeselle' }],
        ['"The love of a dog is a pure blessing."', { es: '"El amor de un perro es una bendición pura."', fr: '« L\'amour d\'un chien est une pure bénédiction. »', de: '„Die Liebe eines Hundes ist ein reiner Segen.“', ar: '«حب الكلب نعمة صافية.»', sw: '"Upendo wa mbwa ni baraka safi."', ha: '"Ƙaunar kare albarka ce mai tsarki."', yo: '"Ìfẹ́ ajá jẹ́ ìbùkún tòótọ́."', zu: '"Uthando lwenja luyisibusiso esimsulwa."', am: '"የውሻ ፍቅር ንጹሕ በረከት ነው።"', af: '"Die liefde van \'n hond is \'n suiwer seën."' }],
        ['Join thousands of verified adopters giving wonderful dogs the loving homes they deserve.', { es: 'Únete a miles de adoptantes verificados que brindan a perros maravillosos el hogar amoroso que merecen.', fr: 'Rejoignez des milliers d\'adoptants vérifiés qui offrent à de merveilleux chiens le foyer aimant qu\'ils méritent.', de: 'Schließen Sie sich Tausenden geprüften Adoptanten an, die wunderbaren Hunden ein liebevolles Zuhause geben.', ar: 'انضم إلى آلاف المتبنين الموثقين الذين يمنحون الكلاب الرائعة المنازل الدافئة التي تستحقها.', sw: 'Jiunge na maelfu ya walezi waliothibitishwa wanaowapa mbwa makao yenye upendo.', ha: 'Haɗu da dubban masu riko da ke ba karnuka gida mai cike da ƙauna.', yo: 'Darapọ̀ mọ́ ẹgbẹẹgbẹ̀rún àwọn olùgbà tó ń fún àwọn ajá ní ilé ìfẹ́.', zu: 'Joyina izinkulungwane zabathathi abaqinisekisiwe abanika izinja amakhaya anothando.', am: 'ለድንቅ ውሾች የሚገባቸውን አፍቃሪ ቤት የሚሰጡ በሺዎች የሚቆጠሩ የተረጋገጡ አሳዳጊዎችን ይቀላቀሉ።', af: 'Sluit aan by duisende geverifieerde aannemers wat wonderlike honde \'n liefdevolle tuiste gee.' }],
        ['Join our dog-loving community to find or rehome dogs safely.', { es: 'Únete a nuestra comunidad amante de los perros para encontrar o reubicar perros con seguridad.', fr: 'Rejoignez notre communauté passionnée pour adopter ou réadopter des chiens en toute sécurité.', de: 'Treten Sie unserer Hundefreunde-Community bei, um Hunde sicher zu finden oder zu vermitteln.', ar: 'انضم إلى مجتمعنا المحب للكلاب للعثور على الكلاب أو إعادة توطينها بأمان.', sw: 'Jiunge na jamii yetu ya wapenzi wa mbwa kupata au kuwapa mbwa makao salama.', ha: 'Shiga ƙungiyarmu ta masoyan karnuka don samu ko ba da karnuka cikin aminci.', yo: 'Darapọ̀ mọ́ àwùjọ olùfẹ́ ajá wa láti rí tàbí gba ajá sílé láìléwu.', zu: 'Joyina umphakathi wethu othanda izinja ukuthola noma ukunika izinja amakhaya ngokuphepha.', am: 'ውሾችን በደህና ለማግኘት ወይም አዲስ ቤት ለመስጠት ማህበረሰባችንን ይቀላቀሉ።', af: 'Sluit aan by ons honde-liefhebbende gemeenskap om honde veilig te vind of te hervestig.' }],
        ['New here? Create a free account using the link below to submit your adoption request.', { es: '¿Nuevo aquí? Crea una cuenta gratis con el enlace de abajo para enviar tu solicitud.', fr: 'Nouveau ici ? Créez un compte gratuit via le lien ci-dessous pour envoyer votre demande d\'adoption.', de: 'Neu hier? Erstellen Sie unten ein kostenloses Konto, um Ihren Antrag einzureichen.', ar: 'جديد هنا؟ أنشئ حساباً مجانياً عبر الرابط أدناه لإرسال طلب التبني.', sw: 'Mgeni hapa? Fungua akaunti ya bure chini ili kutuma ombi lako.', ha: 'Sabon zuwa? Buɗe asusu kyauta a ƙasa don aika bukatarka.', yo: 'Tuntun níhìn-ín? Ṣẹ̀dá àkọọ́lẹ̀ ọ̀fẹ́ ní ìsàlẹ̀ láti fi ìbéèrè ránṣẹ́.', zu: 'Umusha lapha? Dala i-akhawunti yamahhala ngezansi ukuze uthumele isicelo sakho.', am: 'እዚህ አዲስ ነዎት? የጉዲፈቻ ጥያቄዎን ለማስገባት ከታች ነጻ መለያ ይፍጠሩ።', af: 'Nuut hier? Skep \'n gratis rekening hieronder om jou aansoek in te dien.' }],
        ['Your Adopter Client Dashboard will be activated immediately upon registration.', { es: 'Tu Panel de Adoptante se activará inmediatamente al registrarte.', fr: 'Votre Espace Adoptant sera activé immédiatement après l\'inscription.', de: 'Ihr Adoptanten-Dashboard wird sofort nach der Registrierung aktiviert.', ar: 'سيتم تفعيل لوحة المتبني الخاصة بك فور التسجيل.', sw: 'Dashibodi yako ya Mlezi itawashwa mara tu baada ya usajili.', ha: 'Za a kunna Allon Mai Riko naka nan take bayan rajista.', yo: 'Pátákò Olùgbà rẹ yóò ṣiṣẹ́ lẹ́sẹ̀kẹsẹ̀ lẹ́yìn ìforúkọsílẹ̀.', zu: 'Ideshibhodi yakho Yomthathi izosebenza ngokushesha nje lapho ubhalisa.', am: 'የአሳዳጊ ዳሽቦርድዎ እንደተመዘገቡ ወዲያውኑ ይነቃል።', af: 'Jou Aannemer-paneel sal onmiddellik ná registrasie geaktiveer word.' }],
        ['Phone Number', { es: 'Número de Teléfono', fr: 'Numéro de Téléphone', de: 'Telefonnummer', ar: 'رقم الهاتف', sw: 'Namba ya Simu', ha: 'Lambar Waya', yo: 'Nọ́mbà Fóònù', zu: 'Inombolo Yocingo', am: 'ስልክ ቁጥር', af: 'Telefoonnommer' }],

        // Payment Receipt Modal
        ['Payment Successful', { es: 'Pago Exitoso', fr: 'Paiement Réussi', de: 'Zahlung Erfolgreich', ar: 'تم الدفع بنجاح', sw: 'Malipo Yamefanikiwa', ha: 'Biya Ta Yi Nasara', yo: 'Ìsanwó Ti Yọrí Sí Rere', zu: 'Inkokhelo Iphumelele', am: 'ክፍያው ተሳክቷል', af: 'Betaling Suksesvol' }],
        ['Confirmed', { es: 'Confirmado', fr: 'Confirmé', de: 'Bestätigt', ar: 'مؤكد', sw: 'Imethibitishwa', ha: 'An Tabbatar', yo: 'Ti Fọwọ́sí', zu: 'Kuqinisekisiwe', am: 'ተረጋግጧል', af: 'Bevestig' }],
        ['Your payment has been verified. Your adoption is being finalized.', { es: 'Tu pago ha sido verificado. Tu adopción se está finalizando.', fr: 'Votre paiement a été vérifié. Votre adoption est en cours de finalisation.', de: 'Ihre Zahlung wurde überprüft. Ihre Adoption wird abgeschlossen.', ar: 'تم التحقق من دفعتك. جاري إنهاء إجراءات التبني.', sw: 'Malipo yako yamethibitishwa. Uasili wako unakamilishwa.', ha: 'An tabbatar da biyanka. Ana kammala aikin riko.', yo: 'A ti ṣàyẹ̀wò ìsanwó rẹ. Ìgbà-sílé rẹ ń parí lọ́wọ́.', zu: 'Inkokhelo yakho iqinisekisiwe. Ukuthathwa kwakho kuyaphothulwa.', am: 'ክፍያዎ ተረጋግጧል። የጉዲፈቻ ሂደትዎ በመጠናቀቅ ላይ ነው።', af: 'Jou betaling is geverifieer. Jou aanneming word gefinaliseer.' }],
        ['Reference:', { es: 'Referencia:', fr: 'Référence :', de: 'Referenz:', ar: 'المرجع:', sw: 'Rejea:', ha: 'Lambar Shaida:', yo: 'Ìtọ́kasí:', zu: 'Inkomba:', am: 'ማጣቀሻ:', af: 'Verwysing:' }],
        ['Application:', { es: 'Solicitud:', fr: 'Demande :', de: 'Antrag:', ar: 'الطلب:', sw: 'Ombi:', ha: 'Bukata:', yo: 'Ìbéèrè:', zu: 'Isicelo:', am: 'ማመልከቻ:', af: 'Aansoek:' }],
        ['Dog:', { es: 'Perro:', fr: 'Chien :', de: 'Hund:', ar: 'الكلب:', sw: 'Mbwa:', ha: 'Kare:', yo: 'Ajá:', zu: 'Inja:', am: 'ውሻ:', af: 'Hond:' }],
        ['Method:', { es: 'Método:', fr: 'Méthode :', de: 'Methode:', ar: 'الطريقة:', sw: 'Njia:', ha: 'Hanya:', yo: 'Ọ̀nà:', zu: 'Indlela:', am: 'ዘዴ:', af: 'Metode:' }],
        ['Amount Paid:', { es: 'Monto Pagado:', fr: 'Montant Payé :', de: 'Bezahlter Betrag:', ar: 'المبلغ المدفوع:', sw: 'Kiasi Kilicholipwa:', ha: 'Adadin da Aka Biya:', yo: 'Iye Tí A San:', zu: 'Inani Elikhokhiwe:', am: 'የተከፈለ መጠን:', af: 'Bedrag Betaal:' }],
        ['Close Receipt', { es: 'Cerrar Recibo', fr: 'Fermer le Reçu', de: 'Beleg Schließen', ar: 'إغلاق الإيصال', sw: 'Funga Risiti', ha: 'Rufe Rasit', yo: 'Pa Ìwé Ìsanwó Dé', zu: 'Vala Irisidi', am: 'ደረሰኝ ዝጋ', af: 'Maak Kwitansie Toe' }],

        // Application Details, Feedback & Dog Detail Modals
        ['Completed', { es: 'Completada', fr: 'Terminée', de: 'Abgeschlossen', ar: 'مكتمل', sw: 'Imekamilika', ha: 'An Kammala', yo: 'Ti Parí', zu: 'Kuqediwe', am: 'ተጠናቋል', af: 'Voltooi' }],
        ['Dog Information', { es: 'Información del Perro', fr: 'Informations sur le Chien', de: 'Hundeinformationen', ar: 'معلومات الكلب', sw: 'Taarifa za Mbwa', ha: 'Bayanan Kare', yo: 'Àlàyé Ajá', zu: 'Imininingwane Yenja', am: 'የውሻ መረጃ', af: 'Hond Inligting' }],
        ['Personal Information', { es: 'Información Personal', fr: 'Informations Personnelles', de: 'Persönliche Daten', ar: 'المعلومات الشخصية', sw: 'Taarifa Binafsi', ha: 'Bayanan Kai', yo: 'Àlàyé Ara Ẹni', zu: 'Imininingwane Yakho', am: 'የግል መረጃ', af: 'Persoonlike Inligting' }],
        ['Email', { es: 'Correo Electrónico', fr: 'E-mail', de: 'E-Mail', ar: 'البريد الإلكتروني', sw: 'Barua Pepe', ha: 'Imel', yo: 'Ìmeèlì', zu: 'I-imeyili', am: 'ኢሜይል', af: 'E-pos' }],
        ['Phone', { es: 'Teléfono', fr: 'Téléphone', de: 'Telefon', ar: 'الهاتف', sw: 'Simu', ha: 'Waya', yo: 'Fóònù', zu: 'Ucingo', am: 'ስልክ', af: 'Telefoon' }],
        ['Age', { es: 'Edad', fr: 'Âge', de: 'Alter', ar: 'العمر', sw: 'Umri', ha: 'Shekaru', yo: 'Ọjọ́-orí', zu: 'Iminyaka', am: 'ዕድሜ', af: 'Ouderdom' }],
        ['City', { es: 'Ciudad', fr: 'Ville', de: 'Stadt', ar: 'المدينة', sw: 'Mji', ha: 'Gari', yo: 'Ìlú', zu: 'Idolobha', am: 'ከተማ', af: 'Stad' }],
        ['Emergency contact', { es: 'Contacto de emergencia', fr: 'Contact d\'urgence', de: 'Notfallkontakt', ar: 'جهة اتصال الطوارئ', sw: 'Mtu wa dharura', ha: 'Lambar gaggawa', yo: 'Olùbásọ̀rọ̀ pajawiri', zu: 'Othintwayo esimeni esiphuthumayo', am: 'የአደጋ ጊዜ ተጠሪ', af: 'Noodkontak' }],
        ['Living Environment', { es: 'Entorno de Vida', fr: 'Cadre de Vie', de: 'Wohnumfeld', ar: 'بيئة المعيشة', sw: 'Mazingira ya Kuishi', ha: 'Yanayin Rayuwa', yo: 'Àyíká Ìgbé', zu: 'Indawo Yokuhlala', am: 'የመኖሪያ አካባቢ', af: 'Leefomgewing' }],
        ['Outdoor space', { es: 'Espacio exterior', fr: 'Espace extérieur', de: 'Außenbereich', ar: 'مساحة خارجية', sw: 'Nafasi ya nje', ha: 'Filin waje', yo: 'Ààyè ìta', zu: 'Indawo yangaphandle', am: 'የውጭ ቦታ', af: 'Buitenshuise ruimte' }],
        ['Other pets', { es: 'Otras mascotas', fr: 'Autres animaux', de: 'Andere Haustiere', ar: 'حيوانات أليفة أخرى', sw: 'Wanyama wengine', ha: 'Sauran dabbobi', yo: 'Àwọn ẹranko míì', zu: 'Ezinye izilwane', am: 'ሌሎች የቤት እንስሳት', af: 'Ander troeteldiere' }],
        ['Owned dog before', { es: 'Ha tenido perro antes', fr: 'Déjà eu un chien', de: 'Bereits Hund gehabt', ar: 'سبق اقتناء كلب', sw: 'Amewahi kufuga mbwa', ha: 'Ya taɓa kiwon kare', yo: 'Ti ní ajá rí', zu: 'Uke waba nenja', am: 'ከዚህ በፊት ውሻ ነበረዎት', af: 'Voorheen \'n hond besit' }],
        ['Hours alone daily', { es: 'Horas solo al día', fr: 'Heures seul par jour', de: 'Stunden allein pro Tag', ar: 'ساعات البقاء بمفرده يومياً', sw: 'Saa akiwa peke yake', ha: 'Awanni shi kaɗai a rana', yo: 'Wákàtí nìkan lójúmọ́', zu: 'Amahora eyedwa ngosuku', am: 'በቀን ብቻውን የሚቆይበት ሰዓት', af: 'Ure alleen per dag' }],
        ['Yes', { es: 'Sí', fr: 'Oui', de: 'Ja', ar: 'نعم', sw: 'Ndiyo', ha: 'Eh', yo: 'Bẹ́ẹ̀ ni', zu: 'Yebo', am: 'አዎ', af: 'Ja' }],
        ['No', { es: 'No', fr: 'Non', de: 'Nein', ar: 'لا', sw: 'Hapana', ha: 'A\'a', yo: 'Rárá', zu: 'Cha', am: 'አይ', af: 'Nee' }],
        ['Reason for Adoption', { es: 'Motivo de Adopción', fr: 'Raison de l\'Adoption', de: 'Grund für die Adoption', ar: 'سبب التبني', sw: 'Sababu ya Kuasili', ha: 'Dalilin Riko', yo: 'Ìdí Ìgbà-sílé', zu: 'Isizathu Sokuthatha', am: 'የጉዲፈቻ ምክንያት', af: 'Rede Vir Aanneming' }],
        ['Submitted on', { es: 'Enviado el', fr: 'Soumis le', de: 'Eingereicht am', ar: 'تاريخ التقديم', sw: 'Imetumwa tarehe', ha: 'An aika ranar', yo: 'Ti fi ránṣẹ́ ní', zu: 'Kuthunyelwe ngomhla', am: 'የቀረበበት ቀን', af: 'Ingedien op' }],
        ['Your application has been recorded. Our team updates this status as review, payment, and handover progress.', { es: 'Tu solicitud ha sido registrada. Nuestro equipo actualiza este estado a medida que avanzan la revisión, el pago y la entrega.', fr: 'Votre demande a été enregistrée. Notre équipe met à jour ce statut au fil de l\'examen, du paiement et de la remise.', de: 'Ihr Antrag wurde gespeichert. Unser Team aktualisiert diesen Status während Prüfung, Zahlung und Übergabe.', ar: 'تم تسجيل طلبك. يقوم فريقنا بتحديث هذه الحالة مع تقدم المراجعة والدفع والتسليم.', sw: 'Ombi lako limesajiliwa. Timu yetu inasasisha hali hii kadri hatua zinavyoendelea.', ha: 'An rubuta bukatarka. Tawagarmu na sabunta matsayin yayin da ake ci gaba.', yo: 'A ti kọ ìbéèrè rẹ sílẹ̀. Ẹgbẹ́ wa máa ń ṣe àtúnṣe ipò rẹ̀ bí àyẹ̀wò àti ìsanwó ṣe ń lọ.', zu: 'Isicelo sakho sirekhodiwe. Ithimba lethu libuyekeza lesi simo njengoba inqubo iqhubeka.', am: 'ማመልከቻዎ ተመዝግቧል። ቡድናችን ግምገማ፣ ክፍያ እና ርክክብ ሲቀጥል ሁኔታውን ያዘምናል።', af: 'Jou aansoek is aangeteken. Ons span werk hierdie status op soos hersiening, betaling en oorhandiging vorder.' }],
        ['Free', { es: 'Gratis', fr: 'Gratuit', de: 'Kostenlos', ar: 'مجاني', sw: 'Bure', ha: 'Kyauta', yo: 'Ọ̀fẹ́', zu: 'Mahhala', am: 'ነጻ', af: 'Gratis' }],
        ['Free Adoption', { es: 'Adopción Gratuita', fr: 'Adoption Gratuite', de: 'Kostenlose Adoption', ar: 'تبني مجاني', sw: 'Uasili wa Bure', ha: 'Riko Kyauta', yo: 'Ìgbà-sílé Ọ̀fẹ́', zu: 'Ukuthatha Mahhala', am: 'ነጻ ጉዲፈቻ', af: 'Gratis Aanneming' }],
        ['Application Feedback', { es: 'Comentarios de la Solicitud', fr: 'Retour sur la Demande', de: 'Antrags-Feedback', ar: 'ملاحظات الطلب', sw: 'Maoni ya Ombi', ha: 'Jawabin Bukata', yo: 'Èsì Ìbéèrè', zu: 'Impendulo Yesicelo', am: 'የማመልከቻ ግብረመልስ', af: 'Aansoek Terugvoer' }],
        ['Provider\'s Decision', { es: 'Decisión del Refugio', fr: 'Décision du Refuge', de: 'Entscheidung des Anbieters', ar: 'قرار الموفر', sw: 'Uamuzi wa Mtoa Huduma', ha: 'Shawarar Mai Bayarwa', yo: 'Ìpinnu Olùpèsè', zu: 'Isinqumo Somhlinzeki', am: 'የአቅራቢው ውሳኔ', af: 'Verskaffer Se Besluit' }],
        ['Application Not Approved', { es: 'Solicitud No Aprobada', fr: 'Demande Non Approuvée', de: 'Antrag Nicht Genehmigt', ar: 'لم تتم الموافقة على الطلب', sw: 'Ombi Halikuidhinishwa', ha: 'Ba a Amince da Bukata Ba', yo: 'A Kò Fọwọ́sí Ìbéèrè', zu: 'Isicelo Asivunywanga', am: 'ማመልከቻው አልጸደቀም', af: 'Aansoek Nie Goedgekeur Nie' }],
        ['💬 Feedback from the provider', { es: '💬 Comentarios del refugio', fr: '💬 Retour du refuge', de: '💬 Feedback vom Anbieter', ar: '💬 ملاحظات من الموفر', sw: '💬 Maoni kutoka kwa mtoa huduma', ha: '💬 Jawabi daga mai bayarwa', yo: '💬 Èsì láti ọ̀dọ̀ olùpèsè', zu: '💬 Impendulo yomhlinzeki', am: '💬 ከአቅራቢው የተሰጠ አስተያየት', af: '💬 Terugvoer van die verskaffer' }],
        ['Reviewed on', { es: 'Revisado el', fr: 'Examiné le', de: 'Geprüft am', ar: 'تمت المراجعة في', sw: 'Imekaguliwa tarehe', ha: 'An duba ranar', yo: 'Ti ṣàyẹ̀wò ní', zu: 'Kubuyekezwe ngomhla', am: 'የተገመገመበት ቀን', af: 'Hersien op' }],
        ['Reviewed by', { es: 'Revisado por', fr: 'Examiné par', de: 'Geprüft von', ar: 'تمت المراجعة بواسطة', sw: 'Imekaguliwa na', ha: 'Wanda ya duba', yo: 'Ṣàyẹ̀wò láti ọ̀dọ̀', zu: 'Kubuyekezwe ngu', am: 'የገመገመው', af: 'Hersien deur' }],
        ['Dog Provider', { es: 'Refugio / Cuidador', fr: 'Refuge / Éleveur', de: 'Hundeanbieter', ar: 'موفر الكلب', sw: 'Mtoa Huduma wa Mbwa', ha: 'Mai Bayar da Kare', yo: 'Olùpèsè Ajá', zu: 'Umhlinzeki Wenja', am: 'የውሻ አቅራቢ', af: 'Hond Verskaffer' }],
        ['What can you do next?', { es: '¿Qué puedes hacer ahora?', fr: 'Que pouvez-vous faire ensuite ?', de: 'Was können Sie als Nächstes tun?', ar: 'ماذا يمكنك فعله بعد ذلك؟', sw: 'Unaweza kufanya nini sasa?', ha: 'Me za ka iya yi gaba?', yo: 'Kí ni o lè ṣe tẹ̀lé?', zu: 'Yini ongayenza ngokulandelayo?', am: 'ቀጥሎ ምን ማድረግ ይችላሉ?', af: 'Wat kan jy volgende doen?' }],
        ['• Contact the adoption team for clarification.', { es: '• Contacta al equipo de adopción para más detalles.', fr: '• Contactez l\'équipe d\'adoption pour obtenir des précisions.', de: '• Kontaktieren Sie das Adoptionsteam für weitere Infos.', ar: '• تواصل مع فريق التبني لمزيد من التوضيح.', sw: '• Wasiliana na timu ya uasili kwa ufafanuzi.', ha: '• Tuntuɓi ƙungiyar riko don ƙarin bayani.', yo: '• Kan sí ẹgbẹ́ ìgbà-sílé fún àlàyé.', zu: '• Thinta ithimba lokuthatha izinja ukuze uthole incazelo.', am: '• ለተጨማሪ ማብራሪያ የጉዲፈቻ ቡድኑን ያነጋግሩ።', af: '• Kontak die aannemingspan vir verduideliking.' }],
        ['• Explore other dogs that may suit your circumstances.', { es: '• Explora otros perros que puedan adaptarse a tu situación.', fr: '• Découvrez d\'autres chiens adaptés à votre situation.', de: '• Entdecken Sie andere Hunde, die zu Ihnen passen.', ar: '• استكشف كلاباً أخرى قد تناسب ظروفك.', sw: '• Chunguza mbwa wengine wanaoweza kukufaa.', ha: '• Bincika wasu karnukan da za su dace da kai.', yo: '• Ṣàwárí àwọn ajá míì tó lè bá ipò rẹ mu.', zu: '• Hlola ezinye izinja ezingakufanela.', am: '• ከሁኔታዎ ጋር የሚስማሙ ሌሎች ውሾችን ይመልከቱ።', af: '• Verken ander honde wat by jou omstandighede pas.' }],
        ['Browse Available Dogs', { es: 'Ver Perros Disponibles', fr: 'Voir les Chiens Disponibles', de: 'Verfügbare Hunde Ansehen', ar: 'تصفح الكلاب المتاحة', sw: 'Vinjari Mbwa Wanaopatikana', ha: 'Duba Karnuka Masu Samuwa', yo: 'Ṣàwárí Àwọn Ajá Tó Wà', zu: 'Bhrawuza Izinja Ezitholakalayo', am: 'ዝግጁ የሆኑ ውሾችን ይመልከቱ', af: 'Blaai Beskikbare Honde' }],
        ['Available Only', { es: 'Solo Disponibles', fr: 'Disponibles Uniquement', de: 'Nur Verfügbare', ar: 'المتاحة فقط', sw: 'Wanaopatikana Pekee', ha: 'Masu Samuwa Kawai', yo: 'Àwọn Tó Wà Nìkan', zu: 'Ezitholakalayo Kuphela', am: 'ዝግጁ የሆኑ ብቻ', af: 'Slegs Beskikbaar' }],
        ['Pending Match', { es: 'Adopción en Curso', fr: 'Adoption en Cours', de: 'In Vermittlung', ar: 'قيد المطابقة', sw: 'Inasubiri Mechi', ha: 'Ana Jiran Daidaito', yo: 'Ń Retí Ìbámu', zu: 'Kulindwe Ukufaniswa', am: 'በሂደት ላይ', af: 'Hangende Pasmaat' }],
        ['Photos', { es: 'Fotos', fr: 'Photos', de: 'Fotos', ar: 'الصور', sw: 'Picha', ha: 'Hotuna', yo: 'Àwọn Àwòrán', zu: 'Izithombe', am: 'ፎቶዎች', af: 'Foto\'s' }],
        ['▶ Watch Video', { es: '▶ Ver Video', fr: '▶ Voir la Vidéo', de: '▶ Video Ansehen', ar: '▶ مشاهدة الفيديو', sw: '▶ Tazama Video', ha: '▶ Kalli Bidiyo', yo: '▶ Wo Fídíò', zu: '▶ Buka Ividiyo', am: '▶ ቪዲዮ ይመልከቱ', af: '▶ Kyk Video' }],
        ['Open on YouTube ↗', { es: 'Abrir en YouTube ↗', fr: 'Ouvrir sur YouTube ↗', de: 'Auf YouTube öffnen ↗', ar: 'فتح على YouTube ↗', sw: 'Fungua YouTube ↗', ha: 'Buɗe a YouTube ↗', yo: 'Ṣí lórí YouTube ↗', zu: 'Vula ku-YouTube ↗', am: 'በ YouTube ክፈት ↗', af: 'Maak op YouTube oop ↗' }],
        ['Loading video...', { es: 'Cargando video...', fr: 'Chargement de la vidéo...', de: 'Video wird geladen...', ar: 'جاري تحميل الفيديو...', sw: 'Inapakia video...', ha: 'Ana loda bidiyo...', yo: 'Ń gbé fídíò wá...', zu: 'Ilayisha ividiyo...', am: 'ቪዲዮ በመጫን ላይ...', af: 'Laai video...' }],
        ['Color', { es: 'Color', fr: 'Couleur', de: 'Farbe', ar: 'اللون', sw: 'Rangi', ha: 'Launi', yo: 'Àwọ̀', zu: 'Umbala', am: 'ቀለም', af: 'Kleur' }],
        ['Weight', { es: 'Peso', fr: 'Poids', de: 'Gewicht', ar: 'الوزن', sw: 'Uzito', ha: 'Nauyi', yo: 'Ìwọ̀n', zu: 'Isisindo', am: 'ክብደት', af: 'Gewig' }],
        ['Date of Birth', { es: 'Fecha de Nacimiento', fr: 'Date de Naissance', de: 'Geburtsdatum', ar: 'تاريخ الميلاد', sw: 'Tarehe ya Kuzaliwa', ha: 'Ranar Haihuwa', yo: 'Ọjọ́ Ìbí', zu: 'Usuku Lokuzalwa', am: 'የትውልድ ቀን', af: 'Geboortedatum' }],
        ['Address', { es: 'Dirección', fr: 'Adresse', de: 'Adresse', ar: 'العنوان', sw: 'Anwani', ha: 'Adireshi', yo: 'Àdírẹ́sì', zu: 'Ikheli', am: 'አድራሻ', af: 'Adres' }],
        ['Health information', { es: 'Información de salud', fr: 'Informations de santé', de: 'Gesundheitsinfos', ar: 'المعلومات الصحية', sw: 'Taarifa za afya', ha: 'Bayanan lafiya', yo: 'Àlàyé ìlera', zu: 'Imininingwane yezempilo', am: 'የጤና መረጃ', af: 'Gesondheidsinligting' }],
        ['Vaccination', { es: 'Vacunación', fr: 'Vaccination', de: 'Impfung', ar: 'التطعيم', sw: 'Chanjo', ha: 'Rigakafi', yo: 'Abẹ́rẹ́ àjẹsára', zu: 'Ukugonywa', am: 'ክትባት', af: 'Inenting' }],
        ['Vaccinated', { es: 'Vacunado', fr: 'Vacciné', de: 'Geimpft', ar: 'مطعم', sw: 'Amechanjwa', ha: 'An yi masa rigakafi', yo: 'Ti gba abẹ́rẹ́', zu: 'Ugonyiwe', am: 'ተከትቧል', af: 'Gevaksineer' }],
        ['Deworming', { es: 'Desparasitación', fr: 'Vermifuge', de: 'Entwurmung', ar: 'التخلص من الديدان', sw: 'Dawa ya minyoo', ha: 'Maganin tsutsa', yo: 'Ìtọ́jú kòkòrò', zu: 'Ukwelashwa kwezikelemu', am: 'የትል መድኃኒት', af: 'Ontwurming' }],
        ['Neutered / Spayed', { es: 'Esterilizado', fr: 'Stérilisé', de: 'Kastriert', ar: 'معقم', sw: 'Amehasiwa', ha: 'An yi masa tiyata', yo: 'Ti ṣe ìdènà ọmọ', zu: 'Utheniwe', am: 'የተመከነ', af: 'Gesteriliseer' }],
        ['Neutered', { es: 'Esterilizado', fr: 'Stérilisé', de: 'Kastriert', ar: 'معقم', sw: 'Amehasiwa', ha: 'An yi masa tiyata', yo: 'Ti ṣe ìdènà ọmọ', zu: 'Utheniwe', am: 'የተመከነ', af: 'Gesteriliseer' }],
        ['Not yet', { es: 'Aún no', fr: 'Pas encore', de: 'Noch nicht', ar: 'ليس بعد', sw: 'Bado', ha: 'Har yanzu ba tukuna', yo: 'Kò tíì ṣe', zu: 'Hhayi okwamanje', am: 'ገና አልተደረገም', af: 'Nog nie' }],
        ['Microchipped', { es: 'Con microchip', fr: 'Pucé', de: 'Gechipt', ar: 'مزود بشريحة', sw: 'Ana microchip', ha: 'Yana da microchip', yo: 'Ní microchip', zu: 'Une-microchip', am: 'ማይክሮቺፕ አለው', af: 'Met mikroskyfie' }],
        ['Medical conditions or special care:', { es: 'Condiciones médicas o cuidados especiales:', fr: 'Conditions médicales ou soins particuliers :', de: 'Erkrankungen oder besondere Pflege:', ar: 'حالات طبية أو رعاية خاصة:', sw: 'Hali ya kiafya au uangalizi maalum:', ha: 'Yanayin lafiya ko kulawa ta musamman:', yo: 'Ipò ìlera tàbí ìtọ́jú pàtàkì:', zu: 'Izimo zezempilo noma ukunakekelwa okukhethekile:', am: 'የሕክምና ሁኔታ ወይም ልዩ እንክብካቤ:', af: 'Mediese toestande of spesiale sorg:' }],
        ['Listed by', { es: 'Publicado por', fr: 'Publié par', de: 'Eingestellt von', ar: 'نُشر بواسطة', sw: 'Imeorodheshwa na', ha: 'Wanda ya saka', yo: 'Ti tẹ̀ jáde láti ọ̀dọ̀', zu: 'Kufakwe ngu', am: 'የዘረዘረው', af: 'Gelys deur' }],
        ['← Previous', { es: '← Anterior', fr: '← Précédent', de: '← Zurück', ar: '← السابق', sw: '← Iliyopita', ha: '← Baya', yo: '← Tẹ́lẹ̀', zu: '← Okwedlule', am: '← ቀዳሚ', af: '← Vorige' }],
        ['Next →', { es: 'Siguiente →', fr: 'Suivant →', de: 'Weiter →', ar: 'التالي →', sw: 'Ifuatayo →', ha: 'Gaba →', yo: 'Tókàn →', zu: 'Okulandelayo →', am: 'ቀጣይ →', af: 'Volgende →' }],

        // Provider, Admin & Notifications Views
        ['Open →', { es: 'Abrir →', fr: 'Ouvrir →', de: 'Öffnen →', ar: 'فتح ←', sw: 'Fungua →', ha: 'Buɗe →', yo: 'Ṣí →', zu: 'Vula →', am: 'ክፈት →', af: 'Maak Oop →' }],
        ['Sanctuary Overview Breakdown', { es: 'Resumen General del Refugio', fr: 'Aperçu Général du Refuge', de: 'Tierheim-Übersicht', ar: 'ملخص نظرة عامة على الملاذ', sw: 'Muhtasari wa Kimbilio', ha: 'Taƙaitaccen Bayanin Wurin Kula', yo: 'Àkópọ̀ Ibi Ààbò', zu: 'Ukubukezwa Kwendawo', am: 'የማሳደጊያው አጠቃላይ እይታ', af: 'Skuiling Oorsig Uiteensetting' }],
        ['Under your shelter / foster care', { es: 'Bajo tu refugio o acogida', fr: 'Sous votre refuge ou famille d\'accueil', de: 'In Ihrem Tierheim / Ihrer Pflege', ar: 'تحت رعاية مأواك', sw: 'Chini ya kituo chako', ha: 'Ƙarƙashin kulawarka', yo: 'Lábẹ́ ìtọ́jú ibi ààbò rẹ', zu: 'Ngaphansi kwendawo yakho', am: 'በመጠለያዎ ሥር ያሉ', af: 'Onder jou skuiling / pleegsorg' }],
        ['Ready for adoption', { es: 'Listos para adopción', fr: 'Prêt pour l\'adoption', de: 'Bereit zur Adoption', ar: 'جاهز للتبني', sw: 'Tayari kwa uasili', ha: 'A shirye don riko', yo: 'Ṣetán fún ìgbà-sílé', zu: 'Ilungele ukuthathwa', am: 'ለጉዲፈቻ ዝግጁ', af: 'Gereed vir aanneming' }],
        ['Awaiting your approval', { es: 'Esperando tu aprobación', fr: 'En attente de votre approbation', de: 'Wartet auf Ihre Genehmigung', ar: 'بانتظار موافقتك', sw: 'Inasubiri idhini yako', ha: 'Ana jiran amincewarka', yo: 'Ń retí ìfọwọ́sí rẹ', zu: 'Kulinde imvume yakho', am: 'የእርስዎን ማጽደቅ በመጠበቅ ላይ', af: 'Wag op jou goedkeuring' }],
        ['Awaiting approval', { es: 'Esperando aprobación', fr: 'En attente d\'approbation', de: 'Wartet auf Genehmigung', ar: 'بانتظار الموافقة', sw: 'Inasubiri idhini', ha: 'Ana jiran amincewa', yo: 'Ń retí ìfọwọ́sí', zu: 'Kulinde imvume', am: 'ማጽደቅ በመጠበቅ ላይ', af: 'Wag op goedkeuring' }],
        ['Successfully adopted companions', { es: 'Compañeros adoptados con éxito', fr: 'Compagnons adoptés avec succès', de: 'Erfolgreich adoptierte Gefährten', ar: 'رفاق تم تبنيهم بنجاح', sw: 'Marafiki waliopokelewa kwa mafanikio', ha: 'Abokan da suka samu gida', yo: 'Àwọn ajá tí a gbà sílé láṣeyọrí', zu: 'Abangani abathathwe ngempumelelo', am: 'በተሳካ ሁኔታ የተወሰዱ ጓደኞች', af: 'Suksesvol aangenome metgeselle' }],
        ['Successfully adopted', { es: 'Adoptados con éxito', fr: 'Adopté avec succès', de: 'Erfolgreich adoptiert', ar: 'تم التبني بنجاح', sw: 'Amepokelewa kwa mafanikio', ha: 'Ya samu gida lafiya', yo: 'Ti gbà sílé láṣeyọrí', zu: 'Uthathwe ngempumelelo', am: 'በተሳካ ሁኔታ ተወስዷል', af: 'Suksesvol aangeneem' }],
        ['Pending Adoption', { es: 'Adopción Pendiente', fr: 'Adoption en Cours', de: 'Adoption Ausstehend', ar: 'تبني قيد الانتظار', sw: 'Uasili Unasubiri', ha: 'Riko na Jira', yo: 'Ìgbà-sílé Ń Lọ', zu: 'Ukuthathwa Kulindile', am: 'በሂደት ላይ ያለ ጉዲፈቻ', af: 'Hangende Aanneming' }],
        ['In progress', { es: 'En progreso', fr: 'En cours', de: 'In Bearbeitung', ar: 'قيد التنفيذ', sw: 'Inaendelea', ha: 'Ana ci gaba', yo: 'Ń lọ lọ́wọ́', zu: 'Iyaqhubeka', am: 'በሂደት ላይ', af: 'Aan die gang' }],
        ['Declined requests', { es: 'Solicitudes rechazadas', fr: 'Demandes refusées', de: 'Abgelehnte Anträge', ar: 'الطلبات المرفوضة', sw: 'Maombi yaliyokataliwa', ha: 'Bukatun da aka ƙi', yo: 'Àwọn ìbéèrè tí a kọ̀', zu: 'Izicelo ezinqatshiwe', am: 'ውድቅ የተደረጉ ጥያቄዎች', af: 'Afgekeurde versoeke' }],
        ['Handed over', { es: 'Entregado', fr: 'Remis à la famille', de: 'Übergeben', ar: 'تم التسليم', sw: 'Amekabidhiwa', ha: 'An miƙa', yo: 'Ti fi lé lọ́wọ́', zu: 'Idluliselwe', am: 'ተረክቧል', af: 'Oorhandig' }],
        ['Listed', { es: 'Publicado', fr: 'Publiés', de: 'Gelistet', ar: 'معروض', sw: 'Imeorodheshwa', ha: 'An Saka', yo: 'Ti Kọ Sílẹ̀', zu: 'Kufakiwe', am: 'የተዘረዘረ', af: 'Gelys' }],
        ['Deleted', { es: 'Eliminado', fr: 'Supprimé', de: 'Gelöscht', ar: 'محذوف', sw: 'Imefutwa', ha: 'An Share', yo: 'Ti Pa Rẹ́', zu: 'Kususiwe', am: 'የተሰረዘ', af: 'Geskrap' }],
        ['Archived in DB', { es: 'Archivado en BD', fr: 'Archivé en BDD', de: 'In DB Archiviert', ar: 'مؤرشف في القاعدة', sw: 'Imehifadhiwa kwenye DB', ha: 'An Ajiye a DB', yo: 'Ti Fipamọ́ sí DB', zu: 'Kugcinwe ku-DB', am: 'በመረጃ ቋት ተቀምጧል', af: 'In DB Geargiveer' }],
        ['Available & rehomed dogs', { es: 'Perros disponibles y reubicados', fr: 'Chiens disponibles et réadoptés', de: 'Verfügbare & vermittelte Hunde', ar: 'الكلاب المتاحة والموطّنة', sw: 'Mbwa wanaopatikana na waliopata makao', ha: 'Karnuka masu samuwa da masu gida', yo: 'Àwọn ajá tó wà àti tí ó rí ilé', zu: 'Izinja ezitholakalayo nezithole amakhaya', am: 'ዝግጁ እና ቤት ያገኙ ውሾች', af: 'Beskikbare & hervestigde honde' }],
        ['Applications', { es: 'Solicitudes', fr: 'Demandes', de: 'Anträge', ar: 'الطلبات', sw: 'Maombi', ha: 'Bukatu', yo: 'Àwọn Ìbéèrè', zu: 'Izicelo', am: 'ማመልከቻዎች', af: 'Aansoeke' }],
        ['All Activity', { es: 'Toda la Actividad', fr: 'Toute l\'Activité', de: 'Alle Aktivitäten', ar: 'كل النشاط', sw: 'Shughuli Zote', ha: 'Duk Ayyuka', yo: 'Gbogbo Iṣẹ́', zu: 'Yonke Imisebenzi', am: 'ሁሉም እንቅስቃሴ', af: 'Alle Aktiwiteit' }],
        ['Dogs Listed', { es: 'Perros Publicados', fr: 'Chiens Publiés', de: 'Eingestellte Hunde', ar: 'الكلاب المدرجة', sw: 'Mbwa Walioorodheshwa', ha: 'Karnukan da Aka Saka', yo: 'Àwọn Ajá Tí A Kọ Sílẹ̀', zu: 'Izinja Ezifakiwe', am: 'የተዘረዘሩ ውሾች', af: 'Honde Gelys' }],
        ['New Users', { es: 'Nuevos Usuarios', fr: 'Nouveaux Utilisateurs', de: 'Neue Benutzer', ar: 'مستخدمون جدد', sw: 'Watumiaji Wapya', ha: 'Sabbin Masu Amfani', yo: 'Àwọn Olùmúlò Tuntun', zu: 'Abasebenzisi Abasha', am: 'አዲስ ተጠቃሚዎች', af: 'Nuwe Gebruikers' }],
        ['Activity Events', { es: 'Eventos de Actividad', fr: 'Événements d\'Activité', de: 'Aktivitätsereignisse', ar: 'أحداث النشاط', sw: 'Matukio ya Shughuli', ha: 'Abubuwan Aiki', yo: 'Àwọn Ìṣẹ̀lẹ̀ Iṣẹ́', zu: 'Izehlakalo Zemisebenzi', am: 'የእንቅስቃሴ ክስተቶች', af: 'Aktiwiteitsgebeure' }],
        ['Current Period', { es: 'Período Actual', fr: 'Période Actuelle', de: 'Aktueller Zeitraum', ar: 'الفترة الحالية', sw: 'Kipindi cha Sasa', ha: 'Lokacin Yanzu', yo: 'Àkókò Lọ́wọ́lọ́wọ́', zu: 'Isikhathi Samanje', am: 'የአሁኑ ጊዜ', af: 'Huidige Tydperk' }],
        ['Weekly trends across listed dogs, applications, users, and logged events.', { es: 'Tendencias semanales de perros, solicitudes, usuarios y eventos.', fr: 'Tendances hebdomadaires des chiens, demandes, utilisateurs et événements.', de: 'Wöchentliche Trends bei Hunden, Anträgen, Nutzern und Ereignissen.', ar: 'الاتجاهات الأسبوعية للكلاب والطلبات والمستخدمين والأحداث.', sw: 'Mwenendo wa kila wiki wa mbwa, maombi, watumiaji na matukio.', ha: 'Bayanin mako-mako na karnuka, bukatu, masu amfani da ayyuka.', yo: 'Ìtàn ọ̀sẹ̀ ti àwọn ajá, ìbéèrè, olùmúlò àti ìṣẹ̀lẹ̀.', zu: 'Izitayela zeviki zezinja, izicelo, abasebenzisi nezehlakalo.', am: 'ሳምንታዊ የውሾች፣ ማመልከቻዎች፣ ተጠቃሚዎች እና ክስተቶች አዝማሚያ።', af: 'Weeklikse neigings oor honde, aansoeke, gebruikers en gebeure.' }],
        ['Monthly trends across listed dogs, applications, users, and logged events.', { es: 'Tendencias mensuales de perros, solicitudes, usuarios y eventos.', fr: 'Tendances mensuelles des chiens, demandes, utilisateurs et événements.', de: 'Monatliche Trends bei Hunden, Anträgen, Nutzern und Ereignissen.', ar: 'الاتجاهات الشهرية للكلاب والطلبات والمستخدمين والأحداث.', sw: 'Mwenendo wa kila mwezi wa mbwa, maombi, watumiaji na matukio.', ha: 'Bayanin wata-wata na karnuka, bukatu, masu amfani da ayyuka.', yo: 'Ìtàn oṣù ti àwọn ajá, ìbéèrè, olùmúlò àti ìṣẹ̀lẹ̀.', zu: 'Izitayela zenyanga zezinja, izicelo, abasebenzisi nezehlakalo.', am: 'ወርሃዊ የውሾች፣ ማመልከቻዎች፣ ተጠቃሚዎች እና ክስተቶች አዝማሚያ።', af: 'Maandelikse neigings oor honde, aansoeke, gebruikers en gebeure.' }],
        ['All Roles', { es: 'Todos los Roles', fr: 'Tous les Rôles', de: 'Alle Rollen', ar: 'جميع الأدوار', sw: 'Majukumu Yote', ha: 'Duk Matsayi', yo: 'Gbogbo Ipa', zu: 'Zonke Izindima', am: 'ሁሉም ሚናዎች', af: 'Alle Rolle' }],
        ['Date & Time', { es: 'Fecha y Hora', fr: 'Date et Heure', de: 'Datum & Uhrzeit', ar: 'التاريخ والوقت', sw: 'Tarehe na Saa', ha: 'Kwanan Wata da Lokaci', yo: 'Ọjọ́ àti Àkókò', zu: 'Usuku Nesikhathi', am: 'ቀን እና ሰዓት', af: 'Datum & Tyd' }],
        ['User', { es: 'Usuario', fr: 'Utilisateur', de: 'Benutzer', ar: 'المستخدم', sw: 'Mtumiaji', ha: 'Mai Amfani', yo: 'Olùmúlò', zu: 'Umsebenzisi', am: 'ተጠቃሚ', af: 'Gebruiker' }],
        ['Activity', { es: 'Actividad', fr: 'Activité', de: 'Aktivität', ar: 'النشاط', sw: 'Shughuli', ha: 'Aiki', yo: 'Iṣẹ́', zu: 'Umsebenzi', am: 'እንቅስቃሴ', af: 'Aktiwiteit' }],
        ['Details', { es: 'Detalles', fr: 'Détails', de: 'Details', ar: 'التفاصيل', sw: 'Maelezo', ha: 'Cikakken Bayani', yo: 'Àlàyé', zu: 'Imininingwane', am: 'ዝርዝር', af: 'Besonderhede' }],
        ['Role', { es: 'Rol', fr: 'Rôle', de: 'Rolle', ar: 'الدور', sw: 'Jukumu', ha: 'Matsayi', yo: 'Ipa', zu: 'Indima', am: 'ሚና', af: 'Rol' }],
        ['Contact', { es: 'Contacto', fr: 'Contact', de: 'Kontakt', ar: 'الاتصال', sw: 'Mawasiliano', ha: 'Tuntuɓa', yo: 'Ìbánisọ̀rọ̀', zu: 'Ukuxhumana', am: 'መገኛ', af: 'Kontak' }],
        ['Location', { es: 'Ubicación', fr: 'Localisation', de: 'Standort', ar: 'الموقع', sw: 'Mahali', ha: 'Wuri', yo: 'Ibùgbé', zu: 'Indawo', am: 'ቦታ', af: 'Ligging' }],
        ['Joined', { es: 'Registro', fr: 'Inscrit le', de: 'Beigetreten', ar: 'تاريخ الانضمام', sw: 'Alijiunga', ha: 'Ya Shiga', yo: 'Darapọ̀', zu: 'Ujoyine', am: 'የተመዘገበበት', af: 'Aangesluit' }],
        ['Actions', { es: 'Acciones', fr: 'Actions', de: 'Aktionen', ar: 'الإجراءات', sw: 'Vitendo', ha: 'Ayyuka', yo: 'Àwọn Ìgbésẹ̀', zu: 'Izenzo', am: 'ድርጊቶች', af: 'Aksies' }],
        ['Client Adopter', { es: 'Cliente Adoptante', fr: 'Client Adoptant', de: 'Adoptant', ar: 'عميل متبنٍ', sw: 'Mteja Mlezi', ha: 'Abokin Ciniki Mai Riko', yo: 'Olùgbà', zu: 'Ikhasimende Elithathayo', am: 'አሳዳጊ ደንበኛ', af: 'Kliënt Aannemer' }],
        ['Administrator', { es: 'Administrador', fr: 'Administrateur', de: 'Administrator', ar: 'مسؤول', sw: 'Msimamizi', ha: 'Mai Gudanarwa', yo: 'Alákòóso', zu: 'Umlawuli', am: 'አስተዳዳሪ', af: 'Administrateur' }],
        ['Adoption Alerts', { es: 'Alertas de Adopción', fr: 'Alertes d\'Adoption', de: 'Adoptionsmeldungen', ar: 'تنبيهات التبني', sw: 'Arifa za Uasili', ha: 'Sanarwar Riko', yo: 'Àwọn Ìfitọ́nilétí Ìgbà-sílé', zu: 'Izaziso Zokuthatha', am: 'የጉዲፈቻ ማንቂያዎች', af: 'Aannemingswaarskuwings' }],
        ['Platform Activity Alerts', { es: 'Alertas de Actividad', fr: 'Alertes d\'Activité de la Plateforme', de: 'Plattform-Aktivitätsmeldungen', ar: 'تنبيهات نشاط المنصة', sw: 'Arifa za Shughuli', ha: 'Sanarwar Ayyukan Dandamali', yo: 'Àwọn Ìfitọ́nilétí Iṣẹ́', zu: 'Izaziso Zemisebenzi', am: 'የመድረክ እንቅስቃሴ ማንቂያዎች', af: 'Platform Aktiwiteitswaarskuwings' }],
        ['All Applications →', { es: 'Todas las Solicitudes →', fr: 'Toutes les Demandes →', de: 'Alle Anträge →', ar: 'جميع الطلبات ←', sw: 'Maombi Yote →', ha: 'Duk Bukatu →', yo: 'Gbogbo Ìbéèrè →', zu: 'Zonke Izicelo →', am: 'ሁሉም ማመልከቻዎች →', af: 'Alle Aansoeke →' }],
        ['Not Paid', { es: 'No Pagado', fr: 'Non Payé', de: 'Unbezahlt', ar: 'غير مدفوع', sw: 'Haijalipwa', ha: 'Ba a Biya Ba', yo: 'Kò Tíì Sanwó', zu: 'Akukhokhiwe', am: 'አልተከፈለም', af: 'Nie Betaal Nie' }],
        ['View Listed Dogs →', { es: 'Ver Perros Publicados →', fr: 'Voir les Chiens Publiés →', de: 'Gelistete Hunde Ansehen →', ar: 'عرض الكلاب المدرجة ←', sw: 'Tazama Mbwa →', ha: 'Duba Karnuka →', yo: 'Wo Àwọn Ajá →', zu: 'Buka Izinja →', am: 'የተዘረዘሩ ውሾችን ይመልከቱ →', af: 'Sien Gelysde Honde →' }],
        ['View My Dogs', { es: 'Ver Mis Perros', fr: 'Voir Mes Chiens', de: 'Meine Hunde Ansehen', ar: 'عرض كلابي', sw: 'Tazama Mbwa Wangu', ha: 'Duba Karnukana', yo: 'Wo Àwọn Ajá Mi', zu: 'Buka Izinja Zami', am: 'ውሾቼን ይመልከቱ', af: 'Sien My Honde' }],
        ['Edit Profile Details', { es: 'Editar Detalles del Perfil', fr: 'Modifier les Détails du Profil', de: 'Profildetails Bearbeiten', ar: 'تعديل تفاصيل الملف', sw: 'Hariri Maelezo ya Wasifu', ha: 'Gyara Bayanin Profile', yo: 'Ṣàtúnṣe Àlàyé Pẹ́ẹ̀lì', zu: 'Hlela Imininingwane Yephrofayela', am: 'የመገለጫ ዝርዝር አስተካክል', af: 'Wysig Profielbesonderhede' }],
        ['Shelter / Provider Name', { es: 'Nombre del Refugio / Proveedor', fr: 'Nom du Refuge / Prestataire', de: 'Name des Tierheims / Anbieters', ar: 'اسم المأوى / الموفر', sw: 'Jina la Kituo / Mtoa Huduma', ha: 'Sunan Wurin Kula / Mai Bayarwa', yo: 'Orúkọ Ibi Ààbò / Olùpèsè', zu: 'Igama Lendawo / Lomhlinzeki', am: 'የመጠለያ / አቅራቢ ስም', af: 'Skuiling / Verskaffer Naam' }],
        ['City / State', { es: 'Ciudad / Estado', fr: 'Ville / Région', de: 'Stadt / Region', ar: 'المدينة / الولاية', sw: 'Mji / Mkoa', ha: 'Gari / Jiha', yo: 'Ìlú / Ìpínlẹ̀', zu: 'Idolobha / Isifundazwe', am: 'ከተማ / ክልል', af: 'Stad / Provinsie' }],
        ['Not provided', { es: 'No proporcionado', fr: 'Non renseigné', de: 'Nicht angegeben', ar: 'غير متوفر', sw: 'Haijatolewa', ha: 'Ba a bayar ba', yo: 'Kò sí', zu: 'Akunikezwanga', am: 'አልተሰጠም', af: 'Nie verskaf nie' }],
        ['Not set', { es: 'No establecido', fr: 'Non défini', de: 'Nicht festgelegt', ar: 'غير محدد', sw: 'Haijawekwa', ha: 'Ba a saita ba', yo: 'Kò tíì ṣètò', zu: 'Akusethwanga', am: 'አልተቀመጠም', af: 'Nie gestel nie' }],
        ['Verified Sanctuary Client', { es: 'Cliente Verificado del Santuario', fr: 'Client Vérifié du Refuge', de: 'Geprüfter Kunde', ar: 'عميل موثق في الملاذ', sw: 'Mteja Aliyethibitishwa', ha: 'Abokin Ciniki Mai Tabbaci', yo: 'Olùgbà Tó Dájú', zu: 'Ikhasimende Eliqinisekisiwe', am: 'የተረጋገጠ ደንበኛ', af: 'Geverifieerde Skuiling Kliënt' }],
        ['Verified Sanctuary Dog Provider', { es: 'Proveedor Verificado del Santuario', fr: 'Refuge / Prestataire Vérifié', de: 'Geprüfter Hundeanbieter', ar: 'موفر كلاب موثق', sw: 'Mtoa Huduma Aliyethibitishwa', ha: 'Mai Bayarwa Mai Tabbaci', yo: 'Olùpèsè Tó Dájú', zu: 'Umhlinzeki Oqinisekisiwe', am: 'የተረጋገጠ የውሻ አቅራቢ', af: 'Geverifieerde Hond Verskaffer' }],
        ['View your provider sanctuary credentials and update your contact details.', { es: 'Consulta tus credenciales del refugio y actualiza tus datos de contacto.', fr: 'Consultez les identifiants de votre refuge et mettez à jour vos coordonnées.', de: 'Sehen Sie Ihre Tierheim-Daten ein und aktualisieren Sie Ihre Kontakte.', ar: 'اعرض بيانات المأوى الخاص بك وحدّث معلومات الاتصال.', sw: 'Tazama na usasishe maelezo ya kituo chako.', ha: 'Duba kuma sabunta bayanan wurin kulawarka.', yo: 'Wo àti ṣàtúnṣe àlàyé ibi ààbò rẹ.', zu: 'Buka futhi ubuyekeze imininingwane yendawo yakho.', am: 'የመጠለያ መረጃዎን ይመልከቱ እና የመገኛ መረጃዎን ያዘምኑ።', af: 'Bekyk jou skuiling se geloofsbriewe en dateer jou kontakbesonderhede op.' }],
        ['Email address is managed by authentication provider.', { es: 'El correo es gestionado por el proveedor de autenticación.', fr: 'L\'adresse e-mail est gérée par le fournisseur d\'authentification.', de: 'Die E-Mail-Adresse wird vom Authentifizierungsanbieter verwaltet.', ar: 'تتم إدارة البريد الإلكتروني بواسطة مزود المصادقة.', sw: 'Barua pepe inasimamiwa na mtoa huduma wa uthibitishaji.', ha: 'Mai bayar da izini ne ke sarrafa adireshin imel.', yo: 'Olùpèsè ìfọwọ́sowọ́pọ̀ ló ń ṣàkóso ìmeèlì.', zu: 'Ikheli le-imeyili liphethwe umhlinzeki wokuqinisekisa.', am: 'የኢሜይል አድራሻ በማረጋገጫ አቅራቢው ይተዳደራል።', af: 'E-posadres word deur die verifikasieverskaffer bestuur.' }],
        ['New adoption requests and payments from adopters will appear here directly from the database.', { es: 'Las nuevas solicitudes y pagos aparecerán aquí directamente desde la base de datos.', fr: 'Les nouvelles demandes d\'adoption et paiements apparaîtront ici directement depuis la base de données.', de: 'Neue Adoptionsanträge und Zahlungen erscheinen hier direkt aus der Datenbank.', ar: 'ستظهر طلبات التبني والمدفوعات الجديدة هنا مباشرة من قاعدة البيانات.', sw: 'Maombi mapya na malipo yataonekana hapa moja kwa moja.', ha: 'Sabbin bukatun riko da biya za su bayyana anan.', yo: 'Àwọn ìbéèrè tuntun àti ìsanwó yóò hàn níhìn-ín.', zu: 'Izicelo ezintsha nezinkokhelo zizovela lapha.', am: 'አዲስ የጉዲፈቻ ጥያቄዎች እና ክፍያዎች እዚህ በቀጥታ ይታያሉ።', af: 'Nuwe aannemingsaansoeke en betalings sal direk hier verskyn.' }],
        ['Search dogs by name, breed, city, provider...', { es: 'Buscar perros por nombre, raza, ciudad, refugio...', fr: 'Rechercher par nom, race, ville, refuge...', de: 'Hunde nach Name, Rasse, Stadt, Anbieter suchen...', ar: 'ابحث بالاسم أو السلالة أو المدينة أو الموفر...', sw: 'Tafuta mbwa kwa jina, aina, mji...', ha: 'Nemo karnuka da suna, iri, gari...', yo: 'Wá ajá nípa orúkọ, ìran, ìlú...', zu: 'Sesha izinja ngegama, uhlobo, idolobha...', am: 'ውሾችን በስም፣ ዝርያ፣ ከተማ ይፈልጉ...', af: 'Soek honde volgens naam, ras, stad, verskaffer...' }],
        ['Search name, email, phone, city...', { es: 'Buscar nombre, correo, teléfono, ciudad...', fr: 'Rechercher nom, e-mail, téléphone, ville...', de: 'Name, E-Mail, Telefon, Stadt suchen...', ar: 'ابحث بالاسم أو البريد أو الهاتف أو المدينة...', sw: 'Tafuta jina, barua pepe, simu, mji...', ha: 'Nema suna, imel, waya, gari...', yo: 'Wá orúkọ, ìmeèlì, fóònù, ìlú...', zu: 'Sesha igama, i-imeyili, ucingo, idolobha...', am: 'ስም፣ ኢሜይል፣ ስልክ፣ ከተማ ይፈልጉ...', af: 'Soek naam, e-pos, telefoon, stad...' }],
        ['Search user, action, description...', { es: 'Buscar usuario, acción, descripción...', fr: 'Rechercher utilisateur, action, description...', de: 'Benutzer, Aktion, Beschreibung suchen...', ar: 'ابحث بالمستخدم أو الإجراء أو الوصف...', sw: 'Tafuta mtumiaji, kitendo, maelezo...', ha: 'Nema mai amfani, aiki, bayani...', yo: 'Wá olùmúlò, ìgbésẹ̀, àlàyé...', zu: 'Sesha umsebenzisi, isenzo, incazelo...', am: 'ተጠቃሚ፣ ድርጊት፣ መግለጫ ይፈልጉ...', af: 'Soek gebruiker, aksie, beskrywing...' }],
        ['Search by name, breed, gender, city...', { es: 'Buscar por nombre, raza, sexo, ciudad...', fr: 'Rechercher par nom, race, sexe, ville...', de: 'Nach Name, Rasse, Geschlecht, Stadt suchen...', ar: 'ابحث بالاسم أو السلالة أو الجنس أو المدينة...', sw: 'Tafuta kwa jina, aina, jinsia, mji...', ha: 'Nema da suna, iri, jinsi, gari...', yo: 'Wá nípa orúkọ, ìran, ìlú...', zu: 'Sesha ngegama, uhlobo, ubulili, idolobha...', am: 'በስም፣ ዝርያ፣ ጾታ፣ ከተማ ይፈልጉ...', af: 'Soek volgens naam, ras, geslag, stad...' }],
        ['Search APP ID, applicant, dog...', { es: 'Buscar ID APP, solicitante, perro...', fr: 'Rechercher n° APP, demandeur, chien...', de: 'APP-ID, Bewerber, Hund suchen...', ar: 'ابحث برقم الطلب أو المتقدم أو الكلب...', sw: 'Tafuta namba ya APP, mwombaji, mbwa...', ha: 'Nema lambar APP, mai nema, kare...', yo: 'Wá APP ID, olùbéèrè, ajá...', zu: 'Sesha i-APP ID, umfakisicelo, inja...', am: 'የ APP መለያ፣ አመልካች፣ ውሻ ይፈልጉ...', af: 'Soek APP-ID, aansoeker, hond...' }],
        ['Administrator Decision', { es: 'Decisión del Administrador', fr: 'Décision de l\'Administrateur', de: 'Administrator-Entscheidung', ar: 'قرار المسؤول', sw: 'Uamuzi wa Msimamizi', ha: 'Shawarar Mai Gudanarwa', yo: 'Ìpinnu Alákòóso', zu: 'Isinqumo Somlawuli', am: 'የአስተዳዳሪ ውሳኔ', af: 'Administrateur Besluit' }],
        ['Activity Logs →', { es: 'Registros de Actividad →', fr: 'Journal d\'Activité →', de: 'Aktivitätsprotokoll →', ar: 'سجل النشاط ←', sw: 'Kumbukumbu za Shughuli →', ha: 'Tarihin Aiki →', yo: 'Àkọsílẹ̀ Iṣẹ́ →', zu: 'Amarekhodi Emisebenzi →', am: 'የእንቅስቃሴ መዝገቦች →', af: 'Aktiwiteitslogboeke →' }],
        ['Read-Only View', { es: 'Solo Lectura', fr: 'Lecture Seule', de: 'Nur Lesen', ar: 'عرض للقراءة فقط', sw: 'Kusoma Tu', ha: 'Kallo Kawai', yo: 'Kíkà Nìkan', zu: 'Ukufunda Kuphela', am: 'ለማንበብ ብቻ', af: 'Leesalleen Aansig' }],
        ['Current Status', { es: 'Estado Actual', fr: 'Statut Actuel', de: 'Aktueller Status', ar: 'الحالة الحالية', sw: 'Hali ya Sasa', ha: 'Matsayin Yanzu', yo: 'Ipò Lọ́wọ́lọ́wọ́', zu: 'Isimo Samanje', am: 'የአሁኑ ሁኔታ', af: 'Huidige Status' }],
        ['Read-only view. Only the owning dog provider can approve, reject, or change application status.', { es: 'Vista de solo lectura. Solo el refugio propietario puede aprobar, rechazar o cambiar el estado.', fr: 'Vue en lecture seule. Seul le refuge propriétaire peut approuver, refuser ou modifier le statut de la demande.', de: 'Nur-Lese-Ansicht. Nur der zuständige Anbieter kann den Status ändern.', ar: 'عرض للقراءة فقط. يمكن لموفر الكلب فقط الموافقة أو الرفض أو تغيير الحالة.', sw: 'Mwonekano wa kusoma tu. Mtoa huduma pekee anaweza kubadilisha hali.', ha: 'Kallo kawai. Mai bayarwa kaɗai zai iya canza matsayin bukata.', yo: 'Ìwòran kíkà nìkan. Olùpèsè nìkan ló lè yí ipò padà.', zu: 'Ukubuka kuphela. Umhlinzeki kuphela ongashintsha isimo.', am: 'ለማንበብ ብቻ። የውሻው አቅራቢ ብቻ ሁኔታውን መቀየር ይችላል።', af: 'Leesalleen aansig. Slegs die eienaar-verskaffer kan aansoekstatus verander.' }],
        ['Add New User', { es: 'Añadir Nuevo Usuario', fr: 'Ajouter un Utilisateur', de: 'Neuen Benutzer Hinzufügen', ar: 'إضافة مستخدم جديد', sw: 'Ongeza Mtumiaji Mpya', ha: 'Ƙara Sabon Mai Amfani', yo: 'Fi Olùmúlò Tuntun Kún', zu: 'Faka Umsebenzisi Omusha', am: 'አዲስ ተጠቃሚ ጨምር', af: 'Voeg Nuwe Gebruiker By' }],
        ['second', { es: 'segundo', fr: 'seconde', de: 'Sekunde', ar: 'ثانية', sw: 'sekunde', ha: 'daƙiƙa', yo: 'ìṣẹ́jú-àáyá', zu: 'isekhondi', am: 'ሰከንድ', af: 'sekonde' }],
        ['seconds', { es: 'segundos', fr: 'secondes', de: 'Sekunden', ar: 'ثوانٍ', sw: 'sekunde', ha: 'daƙiƙa', yo: 'ìṣẹ́jú-àáyá', zu: 'amasekhondi', am: 'ሰከንዶች', af: 'sekondes' }],
        ['minute', { es: 'minuto', fr: 'minute', de: 'Minute', ar: 'دقيقة', sw: 'dakika', ha: 'minti', yo: 'ìṣẹ́jú', zu: 'umzuzu', am: 'ደቂቃ', af: 'minuut' }],
        ['minutes', { es: 'minutos', fr: 'minutes', de: 'Minuten', ar: 'دقائق', sw: 'dakika', ha: 'mintuna', yo: 'ìṣẹ́jú', zu: 'imizuzu', am: 'ደቂቃዎች', af: 'minute' }],
        ['hour', { es: 'hora', fr: 'heure', de: 'Stunde', ar: 'ساعة', sw: 'saa', ha: 'awa', yo: 'wákàtí', zu: 'ihora', am: 'ሰዓት', af: 'uur' }],
        ['hours', { es: 'horas', fr: 'heures', de: 'Stunden', ar: 'ساعات', sw: 'saa', ha: 'awanni', yo: 'wákàtí', zu: 'amahora', am: 'ሰዓታት', af: 'ure' }],
        ['day', { es: 'día', fr: 'jour', de: 'Tag', ar: 'يوم', sw: 'siku', ha: 'rana', yo: 'ọjọ́', zu: 'usuku', am: 'ቀን', af: 'dag' }],
        ['days', { es: 'días', fr: 'jours', de: 'Tagen', ar: 'أيام', sw: 'siku', ha: 'kwanaki', yo: 'ọjọ́', zu: 'izinsuku', am: 'ቀናት', af: 'dae' }],
        ['week', { es: 'semana', fr: 'semaine', de: 'Woche', ar: 'أسبوع', sw: 'wiki', ha: 'mako', yo: 'ọ̀sẹ̀', zu: 'iviki', am: 'ሳምንት', af: 'week' }],
        ['weeks', { es: 'semanas', fr: 'semaines', de: 'Wochen', ar: 'أسابيع', sw: 'wiki', ha: 'makonni', yo: 'ọ̀sẹ̀', zu: 'amaviki', am: 'ሳምንታት', af: 'weke' }],
        ['month', { es: 'mes', fr: 'mois', de: 'Monat', ar: 'شهر', sw: 'mwezi', ha: 'wata', yo: 'oṣù', zu: 'inyanga', am: 'ወር', af: 'maand' }],
        ['months', { es: 'meses', fr: 'mois', de: 'Monaten', ar: 'أشهر', sw: 'miezi', ha: 'watanni', yo: 'oṣù', zu: 'izinyanga', am: 'ወራት', af: 'maande' }],
        ['year', { es: 'año', fr: 'an', de: 'Jahr', ar: 'سنة', sw: 'mwaka', ha: 'shekara', yo: 'ọdún', zu: 'unyaka', am: 'ዓመት', af: 'jaar' }],
        ['years', { es: 'años', fr: 'ans', de: 'Jahren', ar: 'سنوات', sw: 'miaka', ha: 'shekaru', yo: 'ọdún', zu: 'iminyaka', am: 'ዓመታት', af: 'jaar' }],
        ['All Activities', { es: 'Todas las Actividades', fr: 'Toutes les Activités', de: 'Alle Aktivitäten', ar: 'جميع الأنشطة', sw: 'Shughuli Zote', ha: 'Duk Ayyuka', yo: 'Gbogbo Àṣẹ', zu: 'Zonke Izenzo', am: 'ሁሉም እንቅስቃሴዎች', af: 'Alle Aktiwiteite' }],
        ['Logins & Accounts', { es: 'Inicios de Sesión y Cuentas', fr: 'Connexions et Comptes', de: 'Anmeldungen & Konten', ar: 'تسجيلات الدخول والحسابات', sw: 'Kuingia na Akaunti', ha: 'Shiga da Asusai', yo: 'Ìwọlé àti Àkọọ́lẹ̀', zu: 'Ukungena nama-Akhawunti', am: 'መግቢያዎች እና መለያዎች', af: 'Aanmeldings & Rekeninge' }],
        ['Page Views', { es: 'Páginas Vistas', fr: 'Pages Consultées', de: 'Seitenaufrufe', ar: 'مشاهدات الصفحات', sw: 'Kurasa Zilizotazamwa', ha: 'Shafukan Da Aka Duba', yo: 'Àwọn Ojú-ìwé Tí A Wò', zu: 'Amakhasi Abukiwe', am: 'የታዩ ገጾች', af: 'Bladsybesigtigings' }],
        ['dog deleted', { es: 'perro eliminado', fr: 'chien supprimé', de: 'hund gelöscht', ar: 'تم حذف كلب', sw: 'mbwa amefutwa', ha: 'an share kare', yo: 'ajá tí a pa rẹ́', zu: 'inja isusiwe', am: 'ውሻ ተሰርዟል', af: 'hond geskrap' }],
        ['External Video Link', { es: 'Enlace de Video Externo', fr: 'Lien Vidéo Externe', de: 'Externer Video-Link', ar: 'رابط فيديو خارجي', sw: 'Kiungo cha Video cha Nje', ha: 'Hanyar Bidiyo ta Waje', yo: 'Ìjápọ̀ Fídíò Ìta', zu: 'Isixhumanisi Sevidiyo Yangaphandle', am: 'የውጭ ቪዲዮ አገናኝ', af: 'Eksterne Videoskakel' }],
        ['This video is hosted on an external website that blocks inline playback. Click below to watch it immediately.', { es: 'Este video está alojado en un sitio externo que bloquea la reproducción integrada. Haz clic abajo para verlo de inmediato.', fr: 'Cette vidéo est hébergée sur un site externe qui bloque la lecture intégrée. Cliquez ci-dessous pour la regarder immédiatement.', de: 'Dieses Video wird auf einer externen Website gehostet, die die direkte Wiedergabe blockiert. Klicken Sie unten, um es sofort anzusehen.', ar: 'هذا الفيديو مستضاف على موقع خارجي يمنع التشغيل المدمج. انقر أدناه لمشاهدته فوراً.', sw: 'Video hii iko kwenye tovuti ya nje. Bofya hapa chini ili kuitazama mara moja.', ha: 'Wannan bidiyon yana kan wani shafin waje. Danna ƙasa don kallonsa nan take.', yo: 'Fídíò yìí wà lórí ojú-òpó ìta. Tẹ ìsàlẹ̀ láti wò ó lẹ́sẹ̀kẹsẹ̀.', zu: 'Le vidiyo isendaweni yangaphandle. Chofoza ngezansi ukuze uyibuke ngokushesha.', am: 'ይህ ቪዲዮ በውጭ ድረ-ገጽ ላይ ነው። ወዲያውኑ ለመመልከት ከታች ይጫኑ።', af: 'Hierdie video is op \'n eksterne webwerf. Klik hieronder om dit dadelik te kyk.' }],
        ['Open Video ↗', { es: 'Abrir Video ↗', fr: 'Ouvrir la Vidéo ↗', de: 'Video Öffnen ↗', ar: 'فتح الفيديو ↗', sw: 'Fungua Video ↗', ha: 'Buɗe Bidiyo ↗', yo: 'Ṣí Fídíò ↗', zu: 'Vula Ividiyo ↗', am: 'ቪዲዮ ክፈት ↗', af: 'Maak Video Oop ↗' }],
        ['Location on Map', { es: 'Ubicación en el Mapa', fr: 'Localisation sur la Carte', de: 'Standort auf der Karte', ar: 'الموقع على الخريطة', sw: 'Mahali kwenye Ramani', ha: 'Wuri a Taswira', yo: 'Ibùdó lórí Mápù', zu: 'Indawo Emephini', am: 'በካርታ ላይ ያለው ቦታ', af: 'Ligging op Kaart' }],
        ['Open in Google Maps ↗', { es: 'Abrir en Google Maps ↗', fr: 'Ouvrir dans Google Maps ↗', de: 'In Google Maps öffnen ↗', ar: 'فتح في خرائط جوجل ↗', sw: 'Fungua katika Google Maps ↗', ha: 'Buɗe a Google Maps ↗', yo: 'Ṣí ní Google Maps ↗', zu: 'Vula ku-Google Maps ↗', am: 'በGoogle Maps ክፈት ↗', af: 'Maak oop in Google Maps ↗' }],
        ['Message via Gmail', { es: 'Mensaje por Gmail', fr: 'Message via Gmail', de: 'Nachricht per Gmail', ar: 'رسالة عبر Gmail', sw: 'Tuma Ujumbe Gmail', ha: 'Saƙo ta Gmail', yo: 'Ìfiranṣẹ́ nípasẹ̀ Gmail', zu: 'Umlayezo nge-Gmail', am: 'በGmail መልዕክት ላክ', af: 'Boodskap via Gmail' }],
        ['Message Provider via Gmail', { es: 'Enviar Mensaje al Refugio vía Gmail', fr: 'Contacter le Refuge via Gmail', de: 'Anbieter per Gmail kontaktieren', ar: 'راسل الموفر عبر Gmail', sw: 'Wasiliana na Mtoa Huduma Gmail', ha: 'Tuntuɓi Mai Bayarwa ta Gmail', yo: 'Kàn sí Olùpèsè nípasẹ̀ Gmail', zu: 'Thinta Umhlinzeki nge-Gmail', am: 'አቅራቢውን በGmail ያግኙ', af: 'Kontak Verskaffer via Gmail' }],
        ['Conversations continue directly in Gmail', { es: 'Las conversaciones continúan directamente en Gmail', fr: 'Les échanges continuent directement sur Gmail', de: 'Gespräche laufen direkt über Gmail', ar: 'تستمر المحادثات مباشرة عبر Gmail', sw: 'Mazungumzo yanaendelea moja kwa moja kwenye Gmail', ha: 'Tattaunawa tana ci gaba kai tsaye a Gmail', yo: 'Ìjíròrò ń tẹ̀síwájú tààrà lórí Gmail', zu: 'Izingxoxo ziqhubeka ngqo ku-Gmail', am: 'ውይይቶች በቀጥታ በGmail ይቀጥላሉ', af: 'Gesprekke gaan direk in Gmail voort' }],
        ['Send your message to the dog provider\'s Gmail inbox. They will see it on Gmail and reply directly to your Gmail so you can continue the conversation there.', { es: 'Envía tu mensaje a la bandeja de Gmail del refugio. Lo verán en Gmail y te responderán directamente a tu Gmail.', fr: 'Envoyez votre message dans la boîte Gmail du refuge. Il le verra sur Gmail et vous répondra directement sur votre Gmail pour poursuivre la discussion.', de: 'Senden Sie Ihre Nachricht an das Gmail-Postfach des Anbieters. Er antwortet direkt an Ihr Gmail-Konto.', ar: 'أرسل رسالتك إلى بريد Gmail الخاص بالموفر. سيراها على Gmail ويرد مباشرة على بريدك.', sw: 'Tuma ujumbe wako kwenye Gmail ya mtoa huduma. Watajibu moja kwa moja kwenye Gmail yako.', ha: 'Aika saƙonka zuwa Gmail na mai bayarwa. Za su gani a Gmail kuma su amsa kai tsaye zuwa Gmail naka.', yo: 'Fi ìfiranṣẹ́ rẹ ránṣẹ́ sí Gmail olùpèsè. Wọ́n yóò rí i lórí Gmail wọ́n sì máa dáhùn tààrà sí Gmail rẹ.', zu: 'Thumela umlayezo ku-Gmail yomhlinzeki. Bazowubona ku-Gmail baphendule ngqo ku-Gmail yakho.', am: 'መልዕክትዎን ወደ አቅራቢው Gmail ይላኩ። በGmail አይተው በቀጥታ ወደ እርስዎ Gmail ይመልሳሉ።', af: 'Stuur jou boodskap na die verskaffer se Gmail. Hulle sal direk op jou Gmail antwoord.' }],
        ['Select Dog Provider', { es: 'Seleccionar Refugio', fr: 'Sélectionner le Refuge', de: 'Anbieter wählen', ar: 'اختر موفر الكلاب', sw: 'Chagua Mtoa Huduma', ha: 'Zaɓi Mai Bayarwa', yo: 'Yan Olùpèsè Ajá', zu: 'Khetha Umhlinzeki', am: 'የውሻ አቅራቢ ይምረጡ', af: 'Kies Hondeverskaffer' }],
        ['Send Email', { es: 'Enviar Correo', fr: 'Envoyer l\'E-mail', de: 'E-Mail Senden', ar: 'إرسال بريد', sw: 'Tuma Barua Pepe', ha: 'Aika Imel', yo: 'Fi Ìmeèlì Ránṣẹ́', zu: 'Thumela I-imeyili', am: 'ኢሜይል ላክ', af: 'Stuur E-pos' }],
        ['Open in Gmail ↗', { es: 'Abrir en Gmail ↗', fr: 'Ouvrir dans Gmail ↗', de: 'In Gmail Öffnen ↗', ar: 'فتح في Gmail ↗', sw: 'Fungua Gmail ↗', ha: 'Buɗe a Gmail ↗', yo: 'Ṣí ní Gmail ↗', zu: 'Vula ku-Gmail ↗', am: 'በGmail ክፈት ↗', af: 'Maak oop in Gmail ↗' }],
        ['application deleted', { es: 'solicitud eliminada', fr: 'demande supprimée', de: 'antrag gelöscht', ar: 'تم حذف الطلب', sw: 'ombi limefutwa', ha: 'an share bukata', yo: 'ìbéèrè tí a pa rẹ́', zu: 'isicelo sisusiwe', am: 'ማመልከቻ ተሰርዟል', af: 'aansoek geskrap' }],
        ['Message Us', { es: 'Escríbenos', fr: 'Nous Écrire', de: 'Schreib Uns', ar: 'راسلنا', sw: 'Tuandikie', ha: 'Aika Mana Saƙo', yo: 'Kọ̀wé Sí Wa', zu: 'Sibhalele', am: 'መልዕክት ይላኩልን', af: 'Stuur Boodskap' }],
        ['Dogs listed, adoption applications, and new users per week.', { es: 'Perros publicados, solicitudes de adopción y nuevos usuarios por semana.', fr: 'Chiens publiés, demandes d\'adoption et nouveaux utilisateurs par semaine.', de: 'Gelistete Hunde, Adoptionsanträge und neue Benutzer pro Woche.', ar: 'الكلاب المضافة وطلبات التبني والمستخدمون الجدد أسبوعياً.', sw: 'Mbwa walioorodheshwa, maombi ya malezi na watumiaji wapya kwa wiki.', ha: 'Karnuka da aka jera, bukatun riko da sabbin masu amfani a mako.', yo: 'Àwọn ajá, ìbéèrè ìgbàtọ́jú àti àwọn olùmúlò tuntun lọ́sẹ̀.', zu: 'Izinja ezifakiwe, izicelo nabasebenzisi abasha ngeviki.', am: 'በሳምንት የተመዘገቡ ውሾች፣ ማመልከቻዎች እና አዲስ ተጠቃሚዎች።', af: 'Honde gelys, aansoeke en nuwe gebruikers per week.' }],
        ['Dogs listed, adoption applications, and new users per month.', { es: 'Perros publicados, solicitudes de adopción y nuevos usuarios por mes.', fr: 'Chiens publiés, demandes d\'adoption et nouveaux utilisateurs par mois.', de: 'Gelistete Hunde, Adoptionsanträge und neue Benutzer pro Monat.', ar: 'الكلاب المضافة وطلبات التبني والمستخدمون الجدد شهرياً.', sw: 'Mbwa walioorodheshwa, maombi ya malezi na watumiaji wapya kwa mwezi.', ha: 'Karnuka da aka jera, bukatun riko da sabbin masu amfani a wata.', yo: 'Àwọn ajá, ìbéèrè ìgbàtọ́jú àti àwọn olùmúlò tuntun lóṣù.', zu: 'Izinja ezifakiwe, izicelo nabasebenzisi abasha ngenyanga.', am: 'በወር የተመዘገቡ ውሾች፣ ማመልከቻዎች እና አዲስ ተጠቃሚዎች።', af: 'Honde gelys, aansoeke en nuwe gebruikers per maand.' }]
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
        },
        {
            regex: /^reference:\s*(.+)$/i,
            dict: {
                es: 'Referencia: {1}',
                fr: 'Référence : {1}',
                de: 'Referenz: {1}',
                ar: 'المرجع: {1}',
                sw: 'Rejea: {1}',
                ha: 'Lambar Shaida: {1}',
                yo: 'Ìtọ́kasí: {1}',
                zu: 'Inkomba: {1}',
                am: 'ማጣቀሻ: {1}',
                af: 'Verwysing: {1}'
            }
        },
        {
            regex: /^application\s+(APP-\d+)$/i,
            dict: {
                es: 'Solicitud {1}',
                fr: 'Demande {1}',
                de: 'Antrag {1}',
                ar: 'الطلب {1}',
                sw: 'Ombi {1}',
                ha: 'Bukata {1}',
                yo: 'Ìbéèrè {1}',
                zu: 'Isicelo {1}',
                am: 'ማመልከቻ {1}',
                af: 'Aansoek {1}'
            }
        },
        {
            regex: /^⏱\s*application status:\s*(.+)$/i,
            dict: {
                es: '⏱ Estado de la solicitud: {1}',
                fr: '⏱ Statut de la demande : {1}',
                de: '⏱ Antragsstatus: {1}',
                ar: '⏱ حالة الطلب: {1}',
                sw: '⏱ Hali ya ombi: {1}',
                ha: '⏱ Matsayin bukata: {1}',
                yo: '⏱ Ipò ìbéèrè: {1}',
                zu: '⏱ Isimo sesicelo: {1}',
                am: '⏱ የማመልከቻ ሁኔታ: {1}',
                af: '⏱ Aansoekstatus: {1}'
            },
            translateGroup: 1
        },
        {
            regex: /^(\d+)\s+years?\s+(\d+)\s+months?$/i,
            dict: {
                es: '{1} años {2} meses',
                fr: '{1} ans {2} mois',
                de: '{1} Jahre {2} Monate',
                ar: '{1} سنة و{2} شهر',
                sw: 'Miaka {1} miezi {2}',
                ha: 'Shekara {1} wata {2}',
                yo: 'Ọdún {1} oṣù {2}',
                zu: 'Iminyaka {1} izinyanga {2}',
                am: '{1} ዓመት {2} ወር',
                af: '{1} jaar {2} maande'
            }
        },
        {
            regex: /^(\d+)\s+years?$/i,
            dict: {
                es: '{1} años',
                fr: '{1} ans',
                de: '{1} Jahre',
                ar: '{1} سنة',
                sw: 'Miaka {1}',
                ha: 'Shekara {1}',
                yo: 'Ọdún {1}',
                zu: 'Iminyaka {1}',
                am: '{1} ዓመት',
                af: '{1} jaar'
            }
        },
        {
            regex: /^(\d+)\s+months?$/i,
            dict: {
                es: '{1} meses',
                fr: '{1} mois',
                de: '{1} Monate',
                ar: '{1} شهر',
                sw: 'Miezi {1}',
                ha: 'Wata {1}',
                yo: 'Oṣù {1}',
                zu: 'Izinyanga {1}',
                am: '{1} ወር',
                af: '{1} maande'
            }
        },
        {
            regex: /^about\s+(.+)$/i,
            dict: {
                es: 'Acerca de {1}',
                fr: 'À propos de {1}',
                de: 'Über {1}',
                ar: 'حول {1}',
                sw: 'Kuhusu {1}',
                ha: 'Game da {1}',
                yo: 'Nípa {1}',
                zu: 'Mayelana no-{1}',
                am: 'ስለ {1}',
                af: 'Oor {1}'
            }
        },
        {
            regex: /^all dogs\s*\((\d+)\)$/i,
            dict: {
                es: 'Todos los Perros ({1})',
                fr: 'Tous les Chiens ({1})',
                de: 'Alle Hunde ({1})',
                ar: 'جميع الكلاب ({1})',
                sw: 'Mbwa Wote ({1})',
                ha: 'Duk Karnuka ({1})',
                yo: 'Gbogbo Ajá ({1})',
                zu: 'Zonke Izinja ({1})',
                am: 'ሁሉም ውሾች ({1})',
                af: 'Alle Honde ({1})'
            }
        },
        {
            regex: /^(\d+)\s+applications?$/i,
            dict: {
                es: '{1} solicitud(es)',
                fr: '{1} demande(s)',
                de: '{1} Antrag/Anträge',
                ar: '{1} طلبات',
                sw: 'Maombi {1}',
                ha: 'Bukatu {1}',
                yo: 'Ìbéèrè {1}',
                zu: 'Izicelo {1}',
                am: '{1} ማመልከቻዎች',
                af: '{1} aansoek(e)'
            }
        },
        {
            regex: /^page\s+(\d+)\s+of\s+(\d+)$/i,
            dict: {
                es: 'Página {1} de {2}',
                fr: 'Page {1} sur {2}',
                de: 'Seite {1} von {2}',
                ar: 'صفحة {1} من {2}',
                sw: 'Ukurasa {1} wa {2}',
                ha: 'Shafi {1} cikin {2}',
                yo: 'Ojú-ìwé {1} nínú {2}',
                zu: 'Ikhasi {1} kwangu-{2}',
                am: 'ገጽ {1} ከ {2}',
                af: 'Bladsy {1} van {2}'
            }
        },
        {
            regex: /^sign in to adopt\s+(.+)!$/i,
            dict: {
                es: '¡Inicia sesión para adoptar a {1}!',
                fr: 'Connectez-vous pour adopter {1} !',
                de: 'Melden Sie sich an, um {1} zu adoptieren!',
                ar: 'سجل الدخول لتبني {1}!',
                sw: 'Ingia ili kumchukua {1}!',
                ha: 'Shiga don rike {1}!',
                yo: 'Wọlé láti gba {1} sílé!',
                zu: 'Ngena ukuze uthathe u-{1}!',
                am: '{1}ን ለማሳደግ ይግቡ!',
                af: 'Teken in om {1} aan te neem!'
            }
        },
        {
            regex: /^create your free account to adopt\s+(.+)!$/i,
            dict: {
                es: '¡Crea tu cuenta gratis para adoptar a {1}!',
                fr: 'Créez votre compte gratuit pour adopter {1} !',
                de: 'Erstellen Sie Ihr kostenloses Konto, um {1} zu adoptieren!',
                ar: 'أنشئ حسابك المجاني لتبني {1}!',
                sw: 'Fungua akaunti ya bure ili kumchukua {1}!',
                ha: 'Buɗe asusu kyauta don rike {1}!',
                yo: 'Ṣẹ̀dá àkọọ́lẹ̀ ọ̀fẹ́ rẹ láti gba {1} sílé!',
                zu: 'Dala i-akhawunti yamahhala ukuze uthathe u-{1}!',
                am: '{1}ን ለማሳደግ ነጻ መለያዎን ይፍጠሩ!',
                af: 'Skep jou gratis rekening om {1} aan te neem!'
            }
        },
        {
            regex: /^·\s*(.+)$/,
            dict: {
                es: '· {1}',
                fr: '· {1}',
                de: '· {1}',
                ar: '· {1}',
                sw: '· {1}',
                ha: '· {1}',
                yo: '· {1}',
                zu: '· {1}',
                am: '· {1}',
                af: '· {1}'
            },
            translateGroup: 1
        },
        {
            regex: /^visual proportion of all\s+(\d+)\s+listed\s+dogs?\s+across statuses\.?$/i,
            dict: {
                es: 'Proporción visual de los {1} perros publicados por estado.',
                fr: 'Répartition visuelle des {1} chien(s) publié(s) par statut.',
                de: 'Visuelle Aufteilung aller {1} gelisteten Hunde nach Status.',
                ar: 'التوزيع المرئي لجميع الكلاب المدرجة ({1}) حسب الحالة.',
                sw: 'Mgawanyo wa mbwa {1} walioorodheshwa kwa hali.',
                ha: 'Rabe-raben karnuka {1} da aka saka.',
                yo: 'Ìpín gbogbo àwọn ajá {1} tí a kọ sílẹ̀.',
                zu: 'Ukuhlukaniswa kwezinja ezingu-{1} ezifakiwe.',
                am: 'የሁሉም {1} የተዘረዘሩ ውሾች ሁኔታ ድርሻ።',
                af: 'Visuele verdeling van al {1} gelyste hond(e) per status.'
            }
        },
        {
            regex: /^visual proportion of all\s+(\d+)\s+adoption\s+applications?\s+received\.?$/i,
            dict: {
                es: 'Proporción visual de las {1} solicitudes de adopción recibidas.',
                fr: 'Répartition visuelle des {1} demande(s) d\'adoption reçue(s).',
                de: 'Visuelle Aufteilung aller {1} erhaltenen Adoptionsanträge.',
                ar: 'التوزيع المرئي لجميع طلبات التبني المستلمة ({1}).',
                sw: 'Mgawanyo wa maombi {1} ya uasili yaliyopokelewa.',
                ha: 'Rabe-raben bukatun riko {1} da aka karɓa.',
                yo: 'Ìpín gbogbo àwọn ìbéèrè {1} tí a gbà.',
                zu: 'Ukuhlukaniswa kwezicelo ezingu-{1} ezitholiwe.',
                am: 'የተቀበሏቸው {1} የጉዲፈቻ ማመልከቻዎች ድርሻ።',
                af: 'Visuele verdeling van al {1} aannemingsaansoeke ontvang.'
            }
        },
        {
            regex: /^visual proportion of all\s+(\d+)\s+submitted\s+applications?\s+across each stage\.?$/i,
            dict: {
                es: 'Proporción visual de las {1} solicitudes enviadas por etapa.',
                fr: 'Répartition visuelle des {1} demande(s) soumise(s) par étape.',
                de: 'Visuelle Aufteilung aller {1} eingereichten Anträge nach Phase.',
                ar: 'التوزيع المرئي لجميع الطلبات المقدمة ({1}) حسب المرحلة.',
                sw: 'Mgawanyo wa maombi {1} yaliyotumwa katika kila hatua.',
                ha: 'Rabe-raben bukatu {1} da aka aika a kowane mataki.',
                yo: 'Ìpín gbogbo ìbéèrè {1} tí a fi ránṣẹ́.',
                zu: 'Ukuhlukaniswa kwezicelo ezingu-{1} ezithunyelwe.',
                am: 'የቀረቡት {1} ማመልከቻዎች በእያንዳንዱ ደረጃ ድርሻ።',
                af: 'Visuele verdeling van al {1} ingediende aansoeke per stadium.'
            }
        },
        {
            regex: /^dogs\s*\((\d+)\)$/i,
            dict: {
                es: 'Perros ({1})',
                fr: 'Chiens ({1})',
                de: 'Hunde ({1})',
                ar: 'الكلاب ({1})',
                sw: 'Mbwa ({1})',
                ha: 'Karnuka ({1})',
                yo: 'Àwọn Ajá ({1})',
                zu: 'Izinja ({1})',
                am: 'ውሾች ({1})',
                af: 'Honde ({1})'
            }
        },
        {
            regex: /^applications\s*\((\d+)\)$/i,
            dict: {
                es: 'Solicitudes ({1})',
                fr: 'Demandes ({1})',
                de: 'Anträge ({1})',
                ar: 'الطلبات ({1})',
                sw: 'Maombi ({1})',
                ha: 'Bukatu ({1})',
                yo: 'Àwọn Ìbéèrè ({1})',
                zu: 'Izicelo ({1})',
                am: 'ማመልከቻዎች ({1})',
                af: 'Aansoeke ({1})'
            }
        },
        {
            regex: /^all\s*\((\d+)\)$/i,
            dict: {
                es: 'Todos ({1})',
                fr: 'Tous ({1})',
                de: 'Alle ({1})',
                ar: 'الكل ({1})',
                sw: 'Zote ({1})',
                ha: 'Duka ({1})',
                yo: 'Gbogbo ({1})',
                zu: 'Zonke ({1})',
                am: 'ሁሉም ({1})',
                af: 'Alles ({1})'
            }
        },
        {
            regex: /^all users\s*\((\d+)\)$/i,
            dict: {
                es: 'Todos los Usuarios ({1})',
                fr: 'Tous les Utilisateurs ({1})',
                de: 'Alle Benutzer ({1})',
                ar: 'جميع المستخدمين ({1})',
                sw: 'Watumiaji Wote ({1})',
                ha: 'Duk Masu Amfani ({1})',
                yo: 'Gbogbo Olùmúlò ({1})',
                zu: 'Bonke Abasebenzisi ({1})',
                am: 'ሁሉም ተጠቃሚዎች ({1})',
                af: 'Alle Gebruikers ({1})'
            }
        },
        {
            regex: /^deleted\s*\((\d+)\)$/i,
            dict: {
                es: 'Eliminados ({1})',
                fr: 'Supprimés ({1})',
                de: 'Gelöscht ({1})',
                ar: 'المحذوفة ({1})',
                sw: 'Zilizofutwa ({1})',
                ha: 'Waɗanda Aka Share ({1})',
                yo: 'Tí A Pa Rẹ́ ({1})',
                zu: 'Ezisusiwe ({1})',
                am: 'የተሰረዙ ({1})',
                af: 'Geskrap ({1})'
            }
        },
        {
            regex: /^clear read\s*\((\d+)\)$/i,
            dict: {
                es: 'Limpiar Leídas ({1})',
                fr: 'Effacer les Lues ({1})',
                de: 'Gelesene Leeren ({1})',
                ar: 'مسح المقروءة ({1})',
                sw: 'Futa Zilizosomwa ({1})',
                ha: 'Share Karantattu ({1})',
                yo: 'Kó Tí A Ti Kà Kúrò ({1})',
                zu: 'Sula Ezifundiwe ({1})',
                am: 'የተነበቡትን አጽዳ ({1})',
                af: 'Maak Geleestes Skoon ({1})'
            }
        },
        {
            regex: /^(\d+)\s+awaiting review$/i,
            dict: {
                es: '{1} esperando revisión',
                fr: '{1} en attente d\'examen',
                de: '{1} warten auf Prüfung',
                ar: '{1} بانتظار المراجعة',
                sw: '{1} zinasubiri ukaguzi',
                ha: '{1} na jiran dubawa',
                yo: '{1} ń retí àyẹ̀wò',
                zu: '{1} zilinde ukubuyekezwa',
                am: '{1} ግምገማ በመጠበቅ ላይ',
                af: '{1} wag op hersiening'
            }
        },
        {
            regex: /^(listed dogs|total applications):\s*(\d+)$/i,
            dict: {
                es: '{1}: {2}',
                fr: '{1} : {2}',
                de: '{1}: {2}',
                ar: '{1}: {2}',
                sw: '{1}: {2}',
                ha: '{1}: {2}',
                yo: '{1}: {2}',
                zu: '{1}: {2}',
                am: '{1}: {2}',
                af: '{1}: {2}'
            },
            translateGroup: 1
        },
        {
            regex: /^(available|pending adoption|rehomed|pending|under review|approved|rejected|adopted|completed):\s*(\d+)\s*\(([\d.]+)%\)$/i,
            dict: {
                es: '{1}: {2} ({3}%)',
                fr: '{1} : {2} ({3}%)',
                de: '{1}: {2} ({3}%)',
                ar: '{1}: {2} ({3}%)',
                sw: '{1}: {2} ({3}%)',
                ha: '{1}: {2} ({3}%)',
                yo: '{1}: {2} ({3}%)',
                zu: '{1}: {2} ({3}%)',
                am: '{1}: {2} ({3}%)',
                af: '{1}: {2} ({3}%)'
            },
            translateGroup: 1
        },
        {
            regex: /^chat from\s+(.+)$/i,
            dict: {
                es: 'Mensaje de {1}',
                fr: 'Message de {1}',
                de: 'Nachricht von {1}',
                ar: 'رسالة من {1}',
                sw: 'Ujumbe kutoka {1}',
                ha: 'Saƙo daga {1}',
                yo: 'Ìránṣẹ́ láti ọ̀dọ̀ {1}',
                zu: 'Umlayezo ovela ku-{1}',
                am: 'መልእክት ከ {1}',
                af: 'Boodskap van {1}'
            }
        },
        {
            regex: /^payment confirmed for\s+(.+)$/i,
            dict: {
                es: 'Pago confirmado para {1}',
                fr: 'Paiement confirmé pour {1}',
                de: 'Zahlung bestätigt für {1}',
                ar: 'تم تأكيد الدفع لـ {1}',
                sw: 'Malipo yamethibitishwa kwa {1}',
                ha: 'An tabbatar da biya ga {1}',
                yo: 'Ìsanwó fọwọ́sí fún {1}',
                zu: 'Inkokhelo iqinisekisiwe ku-{1}',
                am: 'ለ {1} ክፍያ ተረጋግጧል',
                af: 'Betaling bevestig vir {1}'
            }
        },
        {
            regex: /^payment confirmed:\s*(.+)$/i,
            dict: {
                es: 'Pago confirmado: {1}',
                fr: 'Paiement confirmé : {1}',
                de: 'Zahlung bestätigt: {1}',
                ar: 'تم تأكيد الدفع: {1}',
                sw: 'Malipo yamethibitishwa: {1}',
                ha: 'An tabbatar da biya: {1}',
                yo: 'Ìsanwó ti fọwọ́sí: {1}',
                zu: 'Inkokhelo iqinisekisiwe: {1}',
                am: 'ክፍያ ተረጋግጧል: {1}',
                af: 'Betaling bevestig: {1}'
            }
        },
        {
            regex: /^verify\s+(.+?)\s+payment for\s+(.+)$/i,
            dict: {
                es: 'Verificar pago {1} para {2}',
                fr: 'Vérifier le paiement {1} pour {2}',
                de: '{1}-Zahlung für {2} prüfen',
                ar: 'تحقق من دفعة {1} لـ {2}',
                sw: 'Thibitisha malipo ya {1} kwa {2}',
                ha: 'Tabbatar da biyan {1} don {2}',
                yo: 'Ṣàyẹ̀wò ìsanwó {1} fún {2}',
                zu: 'Qinisekisa inkokhelo ye-{1} ku-{2}',
                am: 'ለ {2} የ {1} ክፍያን ያረጋግጡ',
                af: 'Verifieer {1}-betaling vir {2}'
            }
        },
        {
            regex: /^send\s+(.+?)\s+account for\s+(.+)$/i,
            dict: {
                es: 'Enviar cuenta {1} para {2}',
                fr: 'Envoyer le compte {1} pour {2}',
                de: '{1}-Konto für {2} senden',
                ar: 'أرسل حساب {1} لـ {2}',
                sw: 'Tuma akaunti ya {1} kwa {2}',
                ha: 'Aika asusun {1} don {2}',
                yo: 'Fi àkọọ́lẹ̀ {1} ránṣẹ́ fún {2}',
                zu: 'Thumela i-akhawunti ye-{1} ku-{2}',
                am: 'ለ {2} የ {1} ሂሳብ ይላኩ',
                af: 'Stuur {1}-rekening vir {2}'
            }
        },
        {
            regex: /^payment requested:\s*(.+)$/i,
            dict: {
                es: 'Pago solicitado: {1}',
                fr: 'Paiement demandé : {1}',
                de: 'Zahlung angefordert: {1}',
                ar: 'تم طلب الدفع: {1}',
                sw: 'Malipo yameombwa: {1}',
                ha: 'An nemi biya: {1}',
                yo: 'Ìbéèrè ìsanwó: {1}',
                zu: 'Inkokhelo iceliwe: {1}',
                am: 'ክፍያ ተጠይቋል: {1}',
                af: 'Betaling aangevra: {1}'
            }
        },
        {
            regex: /^payment sent by client:\s*(.+)$/i,
            dict: {
                es: 'Pago enviado por el cliente: {1}',
                fr: 'Paiement envoyé par le client : {1}',
                de: 'Zahlung vom Kunden gesendet: {1}',
                ar: 'تم إرسال الدفع من العميل: {1}',
                sw: 'Malipo yametumwa na mteja: {1}',
                ha: 'Abokin ciniki ya aika biya: {1}',
                yo: 'Olùgbà fi ìsanwó ránṣẹ́: {1}',
                zu: 'Inkokhelo ithunyelwe yikhasimende: {1}',
                am: 'ደንበኛው ክፍያ ልኳል: {1}',
                af: 'Betaling deur kliënt gestuur: {1}'
            }
        },
        {
            regex: /^payment account sent for\s+(.+)$/i,
            dict: {
                es: 'Cuenta de pago enviada para {1}',
                fr: 'Compte de paiement envoyé pour {1}',
                de: 'Zahlungskonto gesendet für {1}',
                ar: 'تم إرسال حساب الدفع لـ {1}',
                sw: 'Akaunti ya malipo imetumwa kwa {1}',
                ha: 'An aika asusun biya don {1}',
                yo: 'A ti fi àkọọ́lẹ̀ ìsanwó ránṣẹ́ fún {1}',
                zu: 'I-akhawunti yokukhokha ithunyelwe ku-{1}',
                am: 'ለ {1} የክፍያ ሂሳብ ተልኳል',
                af: 'Betaalrekening gestuur vir {1}'
            }
        },
        {
            regex: /^(.+?)\s+paid\s+\$([\d,]+)\s+\((.+?)\)\s+for\s+(.+?)\.?$/i,
            dict: {
                es: '{1} pagó ${2} ({3}) por {4}.',
                fr: '{1} a payé ${2} ({3}) pour {4}.',
                de: '{1} zahlte ${2} ({3}) für {4}.',
                ar: 'دفع {1} مبلغ ${2} ({3}) لـ {4}.',
                sw: '{1} alilipa ${2} ({3}) kwa {4}.',
                ha: '{1} ya biya ${2} ({3}) don {4}.',
                yo: '{1} san ${2} ({3}) fún {4}.',
                zu: '{1} ukhokhe ${2} ({3}) ku-{4}.',
                am: '{1} ለ {4} ${2} ({3}) ከፍሏል።',
                af: '{1} het ${2} ({3}) betaal vir {4}.'
            }
        },
        {
            regex: /^(.+?)\s+paid\s+\$([\d,]+)\s+via\s+(.+?)\s+\((.+?)\)\s+for\s+(.+?)\.?$/i,
            dict: {
                es: '{1} pagó ${2} vía {3} ({4}) por {5}.',
                fr: '{1} a payé ${2} via {3} ({4}) pour {5}.',
                de: '{1} zahlte ${2} per {3} ({4}) für {5}.',
                ar: 'دفع {1} مبلغ ${2} عبر {3} ({4}) لـ {5}.',
                sw: '{1} alilipa ${2} kupitia {3} ({4}) kwa {5}.',
                ha: '{1} ya biya ${2} ta {3} ({4}) don {5}.',
                yo: '{1} san ${2} nípasẹ̀ {3} ({4}) fún {5}.',
                zu: '{1} ukhokhe ${2} nge-{3} ({4}) ku-{5}.',
                am: '{1} በ{3} ${2} ({4}) ለ {5} ከፍሏል።',
                af: '{1} het ${2} via {3} ({4}) betaal vir {5}.'
            }
        },
        {
            regex: /^(.+?)\s+marked\s+\$([\d,]+)\s+\((.+?)\)\s+as sent\.\s*Confirm once received\.?$/i,
            dict: {
                es: '{1} marcó ${2} ({3}) como enviado. Confirma cuando lo recibas.',
                fr: '{1} a signalé ${2} ({3}) comme envoyé. Confirmez dès réception.',
                de: '{1} hat ${2} ({3}) als gesendet markiert. Nach Erhalt bestätigen.',
                ar: 'أشار {1} إلى إرسال ${2} ({3}). أكّد فور الاستلام.',
                sw: '{1} alisema ametuma ${2} ({3}). Thibitisha ukipokea.',
                ha: '{1} ya ce ya aika ${2} ({3}). Tabbatar da zarar ka karɓa.',
                yo: '{1} sọ pé òun ti fi ${2} ({3}) ránṣẹ́. Fọwọ́sí nígbà tí o bá gbà á.',
                zu: '{1} uthe uthumele ${2} ({3}). Qinisekisa uma usukutholile.',
                am: '{1} ${2} ({3}) እንደላከ አመልክቷል። ሲደርስዎ ያረጋግጡ።',
                af: '{1} het ${2} ({3}) as gestuur gemerk. Bevestig sodra ontvang.'
            }
        },
        {
            regex: /^(.+?)\s+wants to pay\s+\$([\d,]+)\s+via\s+(.+?)\s+for\s+(.+?)\.\s*Send your payment account details\.?$/i,
            dict: {
                es: '{1} desea pagar ${2} vía {3} por {4}. Envía tus datos de pago.',
                fr: '{1} souhaite payer ${2} via {3} pour {4}. Envoyez vos coordonnées de paiement.',
                de: '{1} möchte ${2} per {3} für {4} zahlen. Senden Sie Ihre Kontodaten.',
                ar: 'يرغب {1} في دفع ${2} عبر {3} لـ {4}. أرسل بيانات حساب الدفع.',
                sw: '{1} anataka kulipa ${2} kupitia {3} kwa {4}. Tuma maelezo ya akaunti yako.',
                ha: '{1} yana son biya ${2} ta {3} don {4}. Aika bayanan asusunka.',
                yo: '{1} fẹ́ san ${2} nípasẹ̀ {3} fún {4}. Fi àlàyé àkọọ́lẹ̀ rẹ ránṣẹ́.',
                zu: '{1} ufuna ukukhokha ${2} nge-{3} ku-{4}. Thumela imininingwane yakho.',
                am: '{1} ለ {4} ${2} በ{3} መክፈል ይፈልጋል። የክፍያ ሂሳብዎን ይላኩ።',
                af: '{1} wil ${2} via {3} betaal vir {4}. Stuur jou betaalrekening besonderhede.'
            }
        },
        {
            regex: /^new dog added:\s*(.+)$/i,
            dict: {
                es: 'Nuevo perro añadido: {1}',
                fr: 'Nouveau chien ajouté : {1}',
                de: 'Neuer Hund hinzugefügt: {1}',
                ar: 'تمت إضافة كلب جديد: {1}',
                sw: 'Mbwa mpya ameongezwa: {1}',
                ha: 'An ƙara sabon kare: {1}',
                yo: 'A fi ajá tuntun kún un: {1}',
                zu: 'Inja entsha ifakiwe: {1}',
                am: 'አዲስ ውሻ ታክሏል: {1}',
                af: 'Nuwe hond bygevoeg: {1}'
            }
        },
        {
            regex: /^dog removed by provider:\s*(.+)$/i,
            dict: {
                es: 'Perro eliminado por el refugio: {1}',
                fr: 'Chien retiré par le refuge : {1}',
                de: 'Hund vom Anbieter entfernt: {1}',
                ar: 'تمت إزالة كلب بواسطة الموفر: {1}',
                sw: 'Mbwa ameondolewa na mtoa huduma: {1}',
                ha: 'Mai bayarwa ya cire kare: {1}',
                yo: 'Olùpèsè ti yọ ajá kúrò: {1}',
                zu: 'Inja isuswe umhlinzeki: {1}',
                am: 'አቅራቢው ውሻውን አስወግዷል: {1}',
                af: 'Hond deur verskaffer verwyder: {1}'
            }
        },
        {
            regex: /^new request for\s+(.+)$/i,
            dict: {
                es: 'Nueva solicitud para {1}',
                fr: 'Nouvelle demande pour {1}',
                de: 'Neue Anfrage für {1}',
                ar: 'طلب جديد لـ {1}',
                sw: 'Ombi jipya kwa {1}',
                ha: 'Sabuwar bukata don {1}',
                yo: 'Ìbéèrè tuntun fún {1}',
                zu: 'Isicelo esisha sika-{1}',
                am: 'ለ {1} አዲስ ጥያቄ',
                af: 'Nuwe versoek vir {1}'
            }
        },
        {
            regex: /^new application\s+(.+)$/i,
            dict: {
                es: 'Nueva solicitud {1}',
                fr: 'Nouvelle demande {1}',
                de: 'Neuer Antrag {1}',
                ar: 'طلب جديد {1}',
                sw: 'Ombi jipya {1}',
                ha: 'Sabuwar bukata {1}',
                yo: 'Ìbéèrè tuntun {1}',
                zu: 'Isicelo esisha {1}',
                am: 'አዲስ ማመልከቻ {1}',
                af: 'Nuwe aansoek {1}'
            }
        },
        {
            regex: /^application\s+(approved|rejected|under review|completed|pending review):\s*(.+)$/i,
            dict: {
                es: 'Solicitud ({1}): {2}',
                fr: 'Demande ({1}) : {2}',
                de: 'Antrag ({1}): {2}',
                ar: 'الطلب ({1}): {2}',
                sw: 'Ombi ({1}): {2}',
                ha: 'Bukata ({1}): {2}',
                yo: 'Ìbéèrè ({1}): {2}',
                zu: 'Isicelo ({1}): {2}',
                am: 'ማመልከቻ ({1}): {2}',
                af: 'Aansoek ({1}): {2}'
            }
        },
        {
            regex: /^(.+?)\s+listed\s+(.+?)\s+\((.+?)\)\s+in\s+(.+?)\.?$/i,
            dict: {
                es: '{1} publicó a {2} ({3}) en {4}.',
                fr: '{1} a ajouté {2} ({3}) à {4}.',
                de: '{1} hat {2} ({3}) in {4} gelistet.',
                ar: 'أضاف {1} الكلب {2} ({3}) في {4}.',
                sw: '{1} aliongeza {2} ({3}) katika {4}.',
                ha: '{1} ya jera {2} ({3}) a {4}.',
                yo: '{1} fi {2} ({3}) kún àkójọ ní {4}.',
                zu: '{1} ufake u-{2} ({3}) e-{4}.',
                am: '{1} {2} ({3}) በ{4} ዘርዝሯል።',
                af: '{1} het {2} ({3}) in {4} gelys.'
            }
        },
        {
            regex: /^(.+?)\s+deleted\s+(.+?)\s+\((.+?)\)\s+from the platform\.?$/i,
            dict: {
                es: '{1} eliminó a {2} ({3}) de la plataforma.',
                fr: '{1} a supprimé {2} ({3}) de la plateforme.',
                de: '{1} hat {2} ({3}) von der Plattform entfernt.',
                ar: 'حذف {1} الكلب {2} ({3}) من المنصة.',
                sw: '{1} alifuta {2} ({3}) kwenye jukwaa.',
                ha: '{1} ya share {2} ({3}) daga dandalin.',
                yo: '{1} pa {2} ({3}) rẹ́ kúrò lórí pẹpẹ.',
                zu: '{1} ususe u-{2} ({3}) endaweni.',
                am: '{1} {2} ({3}) ከመድረኩ ሰርዟል።',
                af: '{1} het {2} ({3}) van die platform verwyder.'
            }
        },
        {
            regex: /^(.+?)\s+applied for\s+(.+?)\.?$/i,
            dict: {
                es: '{1} solicitó adoptar a {2}.',
                fr: '{1} a postulé pour {2}.',
                de: '{1} hat sich für {2} beworben.',
                ar: 'تقدم {1} بطلب لتبني {2}.',
                sw: '{1} aliomba kumchukua {2}.',
                ha: '{1} ya nemi {2}.',
                yo: '{1} béèrè fún {2}.',
                zu: '{1} ufake isicelo sika-{2}.',
                am: '{1} ለ {2} አመልክቷል።',
                af: '{1} het vir {2} aansoek gedoen.'
            }
        },
        {
            regex: /^(.+?)\s+marked\s+(.+?)\s+\((.+?)\s+for\s+(.+?)\)\s+as\s+(.+?)\.?$/i,
            dict: {
                es: '{1} marcó {2} ({3} para {4}) como {5}.',
                fr: '{1} a marqué {2} ({3} pour {4}) comme {5}.',
                de: '{1} hat {2} ({3} für {4}) als {5} markiert.',
                ar: 'حدّد {1} الطلب {2} ({3} لـ {4}) كـ {5}.',
                sw: '{1} aliweka {2} ({3} kwa {4}) kuwa {5}.',
                ha: '{1} ya sanya {2} ({3} don {4}) a matsayin {5}.',
                yo: '{1} ṣàfihàn {2} ({3} fún {4}) gẹ́gẹ́ bí {5}.',
                zu: '{1} ubeke u-{2} ({3} ka-{4}) njenge-{5}.',
                am: '{1} {2} ({3} ለ {4}) እንደ {5} ምልክት አድርጓል።',
                af: '{1} het {2} ({3} vir {4}) as {5} gemerk.'
            }
        },
        {
            regex: /^provider:\s*(.+)$/i,
            dict: {
                es: 'Refugio: {1}',
                fr: 'Refuge : {1}',
                de: 'Anbieter: {1}',
                ar: 'الموفر: {1}',
                sw: 'Mtoa huduma: {1}',
                ha: 'Mai bayarwa: {1}',
                yo: 'Olùpèsè: {1}',
                zu: 'Umhlinzeki: {1}',
                am: 'አቅራቢ: {1}',
                af: 'Verskaffer: {1}'
            }
        },
        {
            regex: /^(\d+)\s+(seconds?|minutes?|hours?|days?|weeks?|months?|years?)\s+ago(.*)$/i,
            dict: {
                es: 'Hace {1} {2}{3}',
                fr: 'Il y a {1} {2}{3}',
                de: 'Vor {1} {2}{3}',
                ar: 'منذ {1} {2}{3}',
                sw: '{1} {2} zilizopita{3}',
                ha: 'Kafin {1} {2}{3}',
                yo: '{1} {2} sẹ́yìn{3}',
                zu: 'Emuva kwe-{1} {2}{3}',
                am: 'ከ{1} {2} በፊት{3}',
                af: '{1} {2} gelede{3}'
            },
            translateGroup: 2
        }
    ];

    const originalTextMap = new WeakMap();
    const translatedLangMap = new WeakMap();
    const originalPlaceholderMap = new WeakMap();
    const placeholderLangMap = new WeakMap();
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
                const replaced = rule.dict[lang].replace(/\{(\d+)\}/g, (_, n) => {
                    const idx = Number(n);
                    const val = match[idx] ?? '';
                    if (rule.translateGroup === idx && val) {
                        return translateRawText(val, lang);
                    }
                    return val;
                });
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
        if (parent.closest('script, style, noscript, code, pre, svg, [data-no-translate], #language-menu, #lang-dropdown, #current-lang-label, #current-lang-code, #current-lang-short, #current-lang-flag')) {
            return true;
        }
        return false;
    }

    function translateTextNode(node, lang) {
        if (shouldSkipNode(node)) return;
        if (!originalTextMap.has(node)) {
            originalTextMap.set(node, node.nodeValue);
        } else if (translatedLangMap.get(node) === lang) {
            return;
        }
        const sourceText = originalTextMap.get(node);
        const targetText = translateRawText(sourceText, lang);
        translatedLangMap.set(node, lang);
        if (node.nodeValue !== targetText) {
            node.nodeValue = targetText;
        }
    }

    function translatePlaceholderEl(el, lang) {
        if (el.closest('[data-no-translate]')) return;
        if (!originalPlaceholderMap.has(el)) {
            originalPlaceholderMap.set(el, el.getAttribute('placeholder') || '');
        } else if (placeholderLangMap.get(el) === lang) {
            return;
        }
        const sourcePh = originalPlaceholderMap.get(el);
        const targetPh = translateRawText(sourcePh, lang);
        placeholderLangMap.set(el, lang);
        if (el.getAttribute('placeholder') !== targetPh) {
            el.setAttribute('placeholder', targetPh);
        }
    }

    function applyTranslationsToRoot(root, lang) {
        if (!root || isApplying) return;
        isApplying = true;
        try {
            if (root.nodeType === Node.TEXT_NODE) {
                translateTextNode(root, lang);
                return;
            }

            const walker = document.createTreeWalker(root, NodeFilter.SHOW_TEXT);
            let node;
            while ((node = walker.nextNode())) {
                translateTextNode(node, lang);
            }

            if (root.matches && root.matches('input[placeholder], textarea[placeholder]')) {
                translatePlaceholderEl(root, lang);
            }

            const fields = root.querySelectorAll ? root.querySelectorAll('input[placeholder], textarea[placeholder]') : [];
            fields.forEach(el => translatePlaceholderEl(el, lang));
        } finally {
            isApplying = false;
        }
    }

    window.retranslateElement = function (el) {
        if (el && currentLang !== 'en') {
            applyTranslationsToRoot(el, currentLang);
        }
    };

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
        const shortCode = document.getElementById('current-lang-short');
        if (shortCode) {
            shortCode.textContent = (meta.code || 'en').toUpperCase();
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
            updateDynamicTimeGreetings(meta.code);
        }
        window.dispatchEvent(new CustomEvent('site-language-changed', { detail: { code: meta.code } }));
    }

    const TIME_GREETINGS = {
        morning: {
            en: 'GOOD MORNING',
            fr: 'BONJOUR',
            es: 'BUENOS DÍAS',
            de: 'GUTEN MORGEN',
            ar: 'صباح الخير',
            sw: 'HABARI YA ASUBUHI',
            ha: 'INA KWANA',
            yo: 'E KÁÀRỌ̀',
            zu: 'SAWUBONA',
            am: 'እንደምን አደሩ',
            af: 'GOEIEMÔRE'
        },
        afternoon: {
            en: 'GOOD AFTERNOON',
            fr: 'BON APRÈS-MIDI',
            es: 'BUENAS TARDES',
            de: 'GUTEN TAG',
            ar: 'مساء الخير',
            sw: 'HABARI YA MCHANA',
            ha: 'BARKA DA RANA',
            yo: 'E KÁÀSÁN',
            zu: 'SAWUBONA',
            am: 'እንደምን ዋሉ',
            af: 'GOEIEMIDDAG'
        },
        evening: {
            en: 'GOOD EVENING',
            fr: 'BONSOIR',
            es: 'BUENAS NOCHES',
            de: 'GUTEN ABEND',
            ar: 'مساء الخير',
            sw: 'HABARI YA JIONI',
            ha: 'BARKA DA YAMMA',
            yo: 'E KÁALẸ́',
            zu: 'SAWUBONA',
            am: 'እንደምን አመሹ',
            af: 'GOEIENAAND'
        }
    };

    function updateDynamicTimeGreetings(langCode) {
        const hour = new Date().getHours();
        const slot = hour < 12 ? 'morning' : (hour < 18 ? 'afternoon' : 'evening');
        const lang = langCode || currentLang || 'en';
        const prefix = (TIME_GREETINGS[slot] && TIME_GREETINGS[slot][lang]) || TIME_GREETINGS[slot].en;
        document.querySelectorAll('[data-greeting-name]').forEach(el => {
            const name = (el.getAttribute('data-greeting-name') || '').trim();
            el.textContent = name ? `${prefix} ${name}` : prefix;
        });
    }

    setInterval(() => updateDynamicTimeGreetings(currentLang), 60000);

    window.getSiteLanguage = function () {
        return currentLang || 'en';
    };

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
            const pendingNodes = new Set();
            observer = new MutationObserver((mutations) => {
                if (currentLang === 'en' || isApplying) return;
                for (const m of mutations) {
                    for (const added of m.addedNodes) {
                        if (added.nodeType === Node.ELEMENT_NODE || added.nodeType === Node.TEXT_NODE) {
                            pendingNodes.add(added);
                        }
                    }
                }
                if (pendingNodes.size === 0 || scheduled) return;
                scheduled = true;
                requestAnimationFrame(() => {
                    scheduled = false;
                    const batch = Array.from(pendingNodes);
                    pendingNodes.clear();
                    for (const target of batch) {
                        if (target.isConnected) {
                            applyTranslationsToRoot(target, currentLang);
                        }
                    }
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

        // Instant hover prefetching for internal links so tab switches open immediately
        const prefetchedUrls = new Set();
        document.addEventListener('pointerenter', function (e) {
            const anchor = e.target?.closest?.('a[href]');
            if (!anchor) return;
            const href = anchor.getAttribute('href') || '';
            if (!href || href.startsWith('#') || href.startsWith('javascript:') || anchor.target === '_blank' || anchor.hasAttribute('download')) return;
            try {
                const url = new URL(anchor.href, window.location.origin);
                if (url.origin !== window.location.origin || url.href === window.location.href) return;
                if (prefetchedUrls.has(url.href) || url.pathname.includes('logout')) return;
                prefetchedUrls.add(url.href);
                const link = document.createElement('link');
                link.rel = 'prefetch';
                link.as = 'document';
                link.href = url.href;
                document.head.appendChild(link);
            } catch (_) {}
        }, true);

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
