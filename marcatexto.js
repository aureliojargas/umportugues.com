// TODO nome do mês em minúsculas (portugal era maiúscula) CHECAR

// Exemplo:
// require("marcatexto.php");
// $marcado = grifa($texto);

/*
LINK PDF do acordo http://www.priberam.pt/docs/AcOrtog90.pdf
LINK dicionario completo http://www.portaldalinguaportuguesa.org/index.php?action=novoacordo&act=list&version=all

http://www.interney.net/?p=9764462
Várias regras e exceções bem resumidas e formatadas (mas não 100% confiável, conferir!)
Não existe mais hífen:
- Em locuções de qualquer tipo (substantivas, adjetivas, pronominais, verbais, adverbiais, prepositivas ou conjuncionais): cão de guarda, fim de semana, café com leite, pão de mel, sala de jantar, cartão de visita, cor de vinho, à vontade, abaixo de, acerca de etc.
- Exceções: água-de-colônia, arco-da-velha, cor-de-rosa, mais-que-perfeito, pé-de-meia, ao-deus-dará, à queima-roupa.

DICA: Sempre colocar o \w dentro de uma lista: foo[hm][\w]+ pra pegar palavras como foom*á*gico
TODO: evitar listas negadas! sub-<espaço> casa usar [^aeiou\W]
TODO: masculino/feminino nas exceções
TODO: ex/sem
TODO testar palavras parciais
TODO testar plurais
TODO testar variações da mesma palavra
TODO testar maiúscula/minúscula
TODO escapar HTML? (ver site PHP e Google)

MUDOU br: antii* - anti-i*
MUDOU br: anti-r* - antirr*
MUDOU br: anti-s* - antiss*
(idem arqui*)
MUDOU br: auto-a* - autoa*
MUDOU br: auto-c* - autoc*
MUDOU br: auto-r* - autorr*
MUDOU br: auto-s* - autoss*
MUDOU br/pt: ab-r* - abr*
MUDOU br/pt: ad-r* - adr*
MUDOU br/pt: ob-r* - obr*
MUDOU br/pt: sob-r* - sobr*

 GRAFIA

    A reforma aceita duplas grafias em algumas palavras se elas forem pronunciadas tal
    como são escritas.
    Ex.: facto/fato (terno em Portugal)
    -

 MAIÚSCULAS

    É facultativo grafar os títulos com todas as iniciais em maiúscula (exceto monossílabas)
    ou apenas com o primeiro elemento e os substantivos próprios em maiúscula.
    Ex.: As Mulheres de Nelson/As mulheres de Nelson
    -

    O uso obrigatório fica restrito a nomes próprios de pessoas, lugares, instituições,
    periódicos, seres mitológicos, festas, regiões, siglas e iniciais de abreviaturas.
    As maiúsculas são facultativas em áreas do conhecimento, cargos	e locais públicos.
    Ex.: Igreja/igreja, Rua/rua, Edifício/edifício, Sociologia/sociologia,
    Santa/santa, Secretário/secretário

 PORTUGAL

    A principal alteração é o desaparecimento do encontro consonantal quando C ou P não
    é pronunciado.
    Ex.:
        acto -> ato
        adopção -> adoção
        óptimo -> ótimo
    -
    Os portugueses deixarão de escrever húmido e usarão úmido.
    -

    t = t.replace(/ü/g,	'<span class="ok">u</span>');
    t = t.replace(/Ü/g,	'<span class="ok">U</span>');
    t = t.replace(/ôo\b/g,	'<span class="ok">oo</span>');
    t = t.replace(/éia\b/g,	'<span class="ok">eia</span>');
    t = t.replace(/óia\b/g,	'<span class="ok">oia</span>');
    t = t.replace(/óic([ao]s?)\b/g,	'<span class="ok">oic$1</span>');
    t = t.replace(/\b(super|micro|pré)(h\w+)/g,	'<span class="ok">$1-$2</span>'); // -h
    t = t.replace(/\b(micro)(o\w+)/g,		'<span class="ok">$1-$2</span>'); // a-a
    */

(function (global) {
    "use strict";

    const CONFIG = {
        debug: false,
        debugText: false,
        myDomain: "www.UmPortugues.com",
        textoPadrao:
        "Não agüento o cheiro da geléia de pêra feita no microondas, fico com enjôo.",
        textoDuvidas:
        "destróier / destroier\nMéier / Meier\npara-lamas / paralamas\nreescrever / re-escrever\ndia-a-dia / dia a dia"
    };


    /*
    Falhas no "esperadas" no resultado do debug:

        =30: georeferência
        =33: mal-me-quer sem-fim
        =38: pára-quedas pára-quedista
        =92: pára-*
        =OK: não-interativo não-existentes
    */
    const TEXTO_DEBUG = `
(=18) TREMA: agüentar argüição argüir ambigüidades antiqüíssimo bilíngüe cinqüenta conseqüência delinqüente delinqüir eloqüente ensangüentado eqüestre enxágüe freqüente iniqüidade lingüeta lingüiça lingüística pingüim qüinqüênio sagüi seqüestro subseqüente tranqüilo !! aguentar arguição arguir ambiguidades antiquíssimo bilíngue cinquenta consequência delinquente delinquir eloquente ensanguentado equestre enxágue frequente iniquidade lingueta linguiça linguística pinguim quinquênio sagui sequestro subsequente tranquilo / Müeller mülleriano Hübner

(=19) ÔO: vôo enjôo poerdôo abençôo vôos enjôos !! voo enjoo poerdoo abençoo voos enjoos

(=20) ÊEM: crêem dêem lêem vêem !! creem deem leem veem

(=21) ÉI, ÓI: bóia jibóia paranóico idéia assembléia platéia européia geléia apóie apóiem apóio asteróide heróico Coréia Galiléia hebréia jóia !! boia jiboia paranoico ideia assembleia plateia europeia geleia apoie apoiem apoio asteroide heroico Coreia Galileia hebreia joia / hotéis papéis céu troféus dói herói heróis

(=22) Í, Ú: baiúca boiúna feiúra Sauípe cauíla !! baiuca boiuna feiura Sauipe cauila / genuíno genuína

(=23) Ú: argúis redargúis argúi redargúi argúem redargúem / agúe apazigúe argúe averigúem delinqúe desagúe enxagúe obliqúe redargúi redargúe !! arguis redarguis argui redargui arguem redarguem / ague apazigue argue averiguem delinque desague enxague oblique redargui redargue

(=24) Homógrafas: pára péla pélo pêlo pólo pôlo pêra pêro !! [ dêmos fôrma ] pôde pôr têm vêm

----

(=25) Com hífen ...-H...: antihigiênico arquihipérbole circumhospitalar coherdeiro contraharmônico eletrohigrômetro extrahumano geohistória minihotel neohelênico panhelenismo préhistória protohistória semihospitalar sobrehumano subhepático subhumano superhomem ultrahumano !! anti-higiênico arqui-hipérbole circum-hospitalar co-herdeiro contra-harmônico eletro-higrômetro extra-humano geo-história mini-hotel neo-helênico pan-helenismo pré-história proto-história semi-hospitalar sobre-humano sub-hepático sub-humano super-homem ultra-humano / malha malharia malho

(=26) Sem hífen (e sem h) des/in-H: deshumano deshumidificar inhábil inhumano rehabilitar rehidratar rehidratação / des-humano des-humidificar in-hábil in-humano re-habilitar re-hidratar re-hidratação !! desumano desumidificar inábil inumano reabilitar reidratar reidratação / inhaca inhambu inhame inhuma inhaúma

(=27) Com hífen ...A-A...: antiibérico antiimperialista antiinflacionário antiinflamatório autoobservação contraaéreo contraalmirante contraatacar contraataque extraatmosférico infraaxilar microonda microorganismo semiinternato semiinterno supraauricular intraágua intraânsia entreégua entreênfase miniíris microóculos microônibus !! anti-ibérico anti-imperialista anti-inflacionário anti-inflamatório auto-observação contra-aéreo contra-almirante contra-atacar contra-ataque extra-atmosférico infra-axilar micro-onda micro-organismo semi-internato semi-interno supra-auricular intra-água intra-ânsia entre-égua entre-ênfase mini-íris micro-óculos micro-ônibus / antiaéreo autoajuda infraestrutura coobrigação coordenar cooperar cooperação cooptar coocupante preeminência preeminente preencher preenchimento preensão preênsil preestabelecer preestabelecido preexistência preexistente preexistir TODO-more

(=28) Sem hífen ...A-EIOU...: aero-espacial agro-industrial agro-água agro-égua anti-aéreo anti-americano anti-educativo  auto-afirmação auto-ajuda auto-aprendizagem auto-escola auto-estrada auto-instrução co-autor co-edição extra-escolar infra-estrutura neo-impressionista pluri-anual aero-água aero-ânsia aero-égua aero-ênfase aero-íris anti-óculos anti-ônibus !! aeroespacial agroindustrial agroágua agroégua antiaéreo antiamericano antieducativo  autoafirmação autoajuda autoaprendizagem autoescola autoestrada autoinstrução coautor coedição extraescolar infraestrutura neoimpressionista plurianual aeroágua aeroânsia aeroégua aeroênfase aeroíris antióculos antiônibus / anti-ibérico auto-observação infra-axilar infra-água ante-égua anti-íris aero-óculos

(=29) Sem hífen ...A-!HRS...: anti-bloco anti-casa anti-dedo anti-fala anti-galo anti-jaula anti-koala anti-lama anti-macaco anti-nariz anti-pasta anti-quasar anti-tatu anti-vicunha anti-wally anti-xaxim anti-yaya anti-zero / ante-projeto anti-pedagógico auto-peça auto-proteção co-produção geo-política micro-computador pseudo-médico semi-círculo semi-deus semi-novo ultra-moderno !! antibloco anticasa antidedo antifala antigalo antijaula antikoala antilama antimacaco antinariz antipasta antiquasar antitatu antivicunha antiwally antixaxim antiyaya antizero / anteprojeto antipedagógico autopeça autoproteção coprodução geopolítica microcomputador pseudomédico semicírculo semideus seminovo ultramoderno

(=30) Sem hífen ...A-RS...: ante-sala anti-racismo anti-religioso anti-rugas anti-rábico anti-social auto-retrato bio-ritmo co-seno contra-regra contra-senso geo-referência infra-som micro-região micro-sistema mini-saia multi-secular neo-realismo neo-simbolista semi-reta supra-renal ultra-resistente ultra-som ultra-sonografia / antesala antiracismo antireligioso antirugas antirábico antisocial autoretrato bioritmo coseno contraregra contrasenso georeferência infrasom microregião microsistema minisaia multisecular neorealismo neosimbolista semireta suprarenal ultraresistente ultrasom ultrasonografia !! antessala antirracismo antirreligioso antirrugas antirrábico antissocial autorretrato biorritmo cosseno contrarregra contrassenso georreferência infrassom microrregião microssistema minissaia multissecular neorrealismo neossimbolista semirreta suprarrenal ultrarresistente ultrassom ultrassonografia / neorama neorina contrariado contrariar anteral anteriana anterídico anterior

(=31) Sem hífen ...B-AEIOU...: hiper-acidez hiper-ativo inter-escolar inter-estadual inter-estelar inter-estudantil super-amigo super-aquecimento super-econômico super-exigente super-interessante super-otimismo super-água super-ânsia super-égua super-ênfase super-íris super-óculos super-ônibus !! hiperacidez hiperativo interescolar interestadual interestelar interestudantil superamigo superaquecimento supereconômico superexigente superinteressante superotimismo superágua superânsia superégua superênfase superíris superóculos superônibus

(=32) Com hífen ...B-B...: abbloco addado bemmacaco circummacaco exxaxim hiperrequintado interracial mallimpo pannegritude obbloco póssemana semmedo sobbloco subbloco superracista  transsul hiperrealista hiperrequintado interracial interregional interrelação interresistente superresistente superrevista !! ab-bloco ad-dado bem-macaco circum-macaco ex-xaxim hiper-requintado inter-racial mal-limpo pan-negritude ob-bloco pós-semana sem-medo sob-bloco sub-bloco super-racista  trans-sul hiper-realista hiper-requintado inter-racial inter-regional inter-relação inter-resistente super-resistente super-revista / interregno interrogação interrogar interrogativo interrogatório interroguei interrogado interromper interrompes interrompeu interrompi interrompido interrompo interrupção interrupto interruptor

(=33) Sem hífen ...B-!B(!H)...: ab-mala ad-mala circum-feito hiper-mercado inter-municipal mal-feito mal-me-quer ob-mala pan-continente sob-medida sub-trem super-proteção trans-continental !! abmala admala circumfeito hipermercado intermunicipal malfeito malmequer obmala pancontinente sobmedida subtrem superproteção transcontinental / hiper-humano inter-humano sub-humano super-humano trans-humano / ex-mulher pós-graduação sem-fim sem-teto / bem-amado bem-estar bem-feito bem-me-quer bem-te-vi bem-vindo malmequer

(=34) Com hífen sub-BHR: subbloco subhumano subréptil / sub-amigo sub-água sub-casa sub-dedo sub-eclipse sub-égua sub-fala sub-galo sub-iate sub-íris sub-jaula sub-koala sub-lama sub-macaco sub-nariz sub-ovni sub-óculos sub-pasta sub-quasar sub-sapo sub-tatu sub-urubu sub-único sub-vicunha sub-wally sub-xaxim sub-yaya sub-zero !! sub-bloco sub-humano sub-réptil / subamigo subágua subcasa subdedo subeclipse subégua subfala subgalo subiate subíris subjaula subkoala sublama submacaco subnariz subovni subóculos subpardal subquasar subsapo subtatu suburubu subúnico subvicunha subwally subxaxim subyaya subzero

(=35) Com hífen circum-AEIOUHMN: circumamigo circumágua circumeclipse circumégua circumhumano circumiate circumíris circummacaco circumnariz circumovni circumóculos circumurubu circumúnico / circum-bloco circum-casa circum-dedo circum-fala circum-galo circum-jaula circum-koala circum-lama circum-pardal circum-quasar circum-réptil circum-sapo circum-tatu circum-vicunha circum-wally circum-xaxim circum-yaya circum-zero !! circum-amigo circum-água circum-eclipse circum-égua circum-humano circum-iate circum-íris circum-macaco circum-nariz circum-ovni circum-óculos circum-urubu circum-único / circumbloco circumcasa circumdedo circumfala circumgalo circumjaula circumkoala circumlama circumpardal circumquasar circumréptil circumsapo circumtatu circumvicunha circumwally circumxaxim circumyaya circumzero

(=35) Com hífen pan-AEIOUHMN: panmágico panafricano panamericano pannegritude / panamigo panágua paneclipse panégua panhumano paniate paníris panmacaco pannariz panovni panóculos panurubu panúnico / pan-bloco pan-casa pan-dedo pan-fala pan-galo pan-jaula pan-koala pan-lama pan-pardal pan-quasar pan-réptil pan-sapo pan-tatu pan-vicunha pan-wally pan-xaxim pan-yaya pan-zero !! pan-mágico pan-africano pan-americano pan-negritude / pan-amigo pan-água pan-eclipse pan-égua pan-humano pan-iate pan-íris pan-macaco pan-nariz pan-ovni pan-óculos pan-urubu pan-único / panbloco pancasa pandedo panfala pangalo panjaula pankoala panlama panpardal panquasar panréptil pansapo pantatu panvicunha panwally panxaxim panyaya panzero / panaceia panamá panamenho panamense panarício panariz pane panela panegírico panelinha panetone panificação panificadora panifício pano panorama panorâmico / pancada pandemônio panque panqueca

----

(=36) Com hífen além-*: alémamigo alémágua alémbloco alémcasa alémdedo alémeclipse alémégua alémfala alémgalo alémhumano alémiate alémíris alémjaula alémkoala alémlama alémmacaco alémnariz alémovni alémóculos alémpasta alémquasar alémréptil alémsapo alémtatu alémurubu alémúnico alémvicunha alémwally alémxaxim alémyaya alémzero !! além-amigo além-água além-bloco além-casa além-dedo além-eclipse além-égua além-fala além-galo além-humano além-iate além-íris além-jaula além-koala além-lama além-macaco além-nariz além-ovni além-óculos além-pasta além-quasar além-réptil além-sapo além-tatu além-urubu além-único além-vicunha além-wally além-xaxim além-yaya além-zero

(=36) Com hífen aquém-*: aquémamigo aquémágua aquémbloco aquémcasa aquémdedo aquémeclipse aquémégua aquémfala aquémgalo aquémhumano aquémiate aquémíris aquémjaula aquémkoala aquémlama aquémmacaco aquémnariz aquémovni aquémóculos aquémpasta aquémquasar aquémréptil aquémsapo aquémtatu aquémurubu aquémúnico aquémvicunha aquémwally aquémxaxim aquémyaya aquémzero !! aquém-amigo aquém-água aquém-bloco aquém-casa aquém-dedo aquém-eclipse aquém-égua aquém-fala aquém-galo aquém-humano aquém-iate aquém-íris aquém-jaula aquém-koala aquém-lama aquém-macaco aquém-nariz aquém-ovni aquém-óculos aquém-pasta aquém-quasar aquém-réptil aquém-sapo aquém-tatu aquém-urubu aquém-único aquém-vicunha aquém-wally aquém-xaxim aquém-yaya aquém-zero

(=36) Com hífen grã-*: grãamigo grãágua grãbloco grãcasa grãdedo grãeclipse grãégua grãfala grãgalo grãhumano grãiate grãíris grãjaula grãkoala grãlama grãmacaco grãnariz grãovni grãóculos grãpasta grãquasar grãréptil grãsapo grãtatu grãurubu grãúnico grãvicunha grãwally grãxaxim grãyaya grãzero !! grã-amigo grã-água grã-bloco grã-casa grã-dedo grã-eclipse grã-égua grã-fala grã-galo grã-humano grã-iate grã-íris grã-jaula grã-koala grã-lama grã-macaco grã-nariz grã-ovni grã-óculos grã-pasta grã-quasar grã-réptil grã-sapo grã-tatu grã-urubu grã-único grã-vicunha grã-wally grã-xaxim grã-yaya grã-zero / grã-duquesa grã-fina

(=36) Com hífen grão-*: grãoamigo grãoágua grãobloco grãocasa grãodedo grãoeclipse grãoégua grãofala grãogalo grãohumano grãoiate grãoíris grãojaula grãokoala grãolama grãomacaco grãonariz grãoovni grãoóculos grãopasta grãoquasar grãoréptil grãosapo grãotatu grãourubu grãoúnico grãovicunha grãowally grãoxaxim grãoyaya grãozero !! grão-amigo grão-água grão-bloco grão-casa grão-dedo grão-eclipse grão-égua grão-fala grão-galo grão-humano grão-iate grão-íris grão-jaula grão-koala grão-lama grão-macaco grão-nariz grão-ovni grão-óculos grão-pasta grão-quasar grão-réptil grão-sapo grão-tatu grão-urubu grão-único grão-vicunha grão-wally grão-xaxim grão-yaya grão-zero

(=36) Com hífen pós-*: pósamigo póságua pósbloco póscasa pósdedo póseclipse póségua pósfala pósgalo póshumano pósiate pósíris pósjaula póskoala póslama pósmacaco pósnariz pósovni pósóculos póspasta pósquasar pósréptil póssapo póstatu pósurubu pósúnico pósvicunha póswally pósxaxim pósyaya pószero !! pós-amigo pós-água pós-bloco pós-casa pós-dedo pós-eclipse pós-égua pós-fala pós-galo pós-humano pós-iate pós-íris pós-jaula pós-koala pós-lama pós-macaco pós-nariz pós-ovni pós-óculos pós-pasta pós-quasar pós-réptil pós-sapo pós-tatu pós-urubu pós-único pós-vicunha pós-wally pós-xaxim pós-yaya pós-zero / póstero póstumo

(=36) Com hífen pré-*: préamigo préágua prébloco précasa prédedo préeclipse préégua préfala prégalo préhumano préiate préíris préjaula prékoala prélama prémacaco prénariz préovni préóculos prépasta préquasar préréptil présapo prétatu préurubu préúnico prévicunha préwally préxaxim préyaya prézero !! pré-amigo pré-água pré-bloco pré-casa pré-dedo pré-eclipse pré-égua pré-fala pré-galo pré-humano pré-iate pré-íris pré-jaula pré-koala pré-lama pré-macaco pré-nariz pré-ovni pré-óculos pré-pasta pré-quasar pré-réptil pré-sapo pré-tatu pré-urubu pré-único pré-vicunha pré-wally pré-xaxim pré-yaya pré-zero / prédica prédio prélio préstimo préstito prévio prévia

(=36) Com hífen pró-*: próamigo próágua próbloco prócasa pródedo próeclipse próégua prófala prógalo próhumano próiate próíris prójaula prókoala prólama prómacaco prónariz próovni próóculos própasta próquasar próréptil prósapo prótatu próurubu próúnico próvicunha prówally próxaxim próyaya prózero !! pró-amigo pró-água pró-bloco pró-casa pró-dedo pró-eclipse pró-égua pró-fala pró-galo pró-humano pró-iate pró-íris pró-jaula pró-koala pró-lama pró-macaco pró-nariz pró-ovni pró-óculos pró-pasta pró-quasar pró-réptil pró-sapo pró-tatu pró-urubu pró-único pró-vicunha pró-wally pró-xaxim pró-yaya pró-zero / prócer prócere próclise pródigo pródiga pródromo prófase prófugo prófuga prógnato prólogo própole própolis próprio própria próspero próspera próstata prótese próton próvido próvida próximo próxima

(=36) Com hífen recém-*: recémamigo recémágua recémbloco recémcasa recémdedo recémeclipse recémégua recémfala recémgalo recémhumano recémiate recémíris recémjaula recémkoala recémlama recémmacaco recémnariz recémovni recémóculos recémpasta recémquasar recémréptil recémsapo recémtatu recémurubu recémúnico recémvicunha recémwally recémxaxim recémyaya recémzero !! recém-amigo recém-água recém-bloco recém-casa recém-dedo recém-eclipse recém-égua recém-fala recém-galo recém-humano recém-iate recém-íris recém-jaula recém-koala recém-lama recém-macaco recém-nariz recém-ovni recém-óculos recém-pasta recém-quasar recém-réptil recém-sapo recém-tatu recém-urubu recém-único recém-vicunha recém-wally recém-xaxim recém-yaya recém-zero

(=36) Com hífen sota-*: sotaamigo sotaágua sotabloco sotacasa sotadedo sotaeclipse sotaégua sotafala sotagalo sotahumano sotaiate sotaíris sotajaula sotakoala sotalama sotamacaco sotanariz sotaovni sotaóculos sotapasta sotaquasar sotaréptil sotasapo sotatatu sotaurubu sotaúnico sotavicunha sotawally sotaxaxim sotayaya sotazero !! sota-amigo sota-água sota-bloco sota-casa sota-dedo sota-eclipse sota-égua sota-fala sota-galo sota-humano sota-iate sota-íris sota-jaula sota-koala sota-lama sota-macaco sota-nariz sota-ovni sota-óculos sota-pasta sota-quasar sota-réptil sota-sapo sota-tatu sota-urubu sota-único sota-vicunha sota-wally sota-xaxim sota-yaya sota-zero / sotaque sotavento

(=36) Com hífen soto-*: sotoamigo sotoágua sotobloco sotocasa sotodedo sotoeclipse sotoégua sotofala sotogalo sotohumano sotoiate sotoíris sotojaula sotokoala sotolama sotomacaco sotonariz sotoovni sotoóculos sotopasta sotoquasar sotoréptil sotosapo sototatu sotourubu sotoúnico sotovicunha sotowally sotoxaxim sotoyaya sotozero !! soto-amigo soto-água soto-bloco soto-casa soto-dedo soto-eclipse soto-égua soto-fala soto-galo soto-humano soto-iate soto-íris soto-jaula soto-koala soto-lama soto-macaco soto-nariz soto-ovni soto-óculos soto-pasta soto-quasar soto-réptil soto-sapo soto-tatu soto-urubu soto-único soto-vicunha soto-wally soto-xaxim soto-yaya soto-zero / sotopor

(=36) Com hífen vice-*: viceamigo viceágua vicebloco vicecasa vicededo viceeclipse viceégua vicefala vicegalo vicehumano viceiate viceíris vicejaula vicekoala vicelama vicemacaco vicenariz viceovni viceóculos vicepasta vicequasar viceréptil vicesapo vicetatu viceurubu viceúnico vicevicunha vicewally vicexaxim viceyaya vicezero !! vice-amigo vice-água vice-bloco vice-casa vice-dedo vice-eclipse vice-égua vice-fala vice-galo vice-humano vice-iate vice-íris vice-jaula vice-koala vice-lama vice-macaco vice-nariz vice-ovni vice-óculos vice-pasta vice-quasar vice-réptil vice-sapo vice-tatu vice-urubu vice-único vice-vicunha vice-wally vice-xaxim vice-yaya vice-zero / vicejante vicejar

(=36) Com hífen vizo-*: vizoamigo vizoágua vizobloco vizocasa vizodedo vizoeclipse vizoégua vizofala vizogalo vizohumano vizoiate vizoíris vizojaula vizokoala vizolama vizomacaco vizonariz vizoovni vizoóculos vizopasta vizoquasar vizoréptil vizosapo vizotatu vizourubu vizoúnico vizovicunha vizowally vizoxaxim vizoyaya vizozero !! vizo-amigo vizo-água vizo-bloco vizo-casa vizo-dedo vizo-eclipse vizo-égua vizo-fala vizo-galo vizo-humano vizo-iate vizo-íris vizo-jaula vizo-koala vizo-lama vizo-macaco vizo-nariz vizo-ovni vizo-óculos vizo-pasta vizo-quasar vizo-réptil vizo-sapo vizo-tatu vizo-urubu vizo-único vizo-vicunha vizo-wally vizo-xaxim vizo-yaya vizo-zero

----

(=37) Sem hífen co-!H: co-amigo co-água co-bloco co-casa co-dedo co-eclipse co-égua co-fala co-galo co-iate co-íris co-jaula co-koala co-lama co-macaco co-nariz co-ovni co-óculos co-pasta co-quasar co-réptil co-sapo co-tatu co-urubu co-único co-vicunha co-wally co-xaxim co-yaya co-zero / co-autor co-educação co-produção !! coamigo coágua cobloco cocasa codedo coeclipse coégua cofala cogalo coiate coíris cojaula cokoala colama comacaco conariz coovni coóculos copasta coquasar coréptil cosapo cotatu courubu coúnico covicunha cowally coxaxim coyaya cozero / coautor coedição coeducação co-herdeiro

(=38) Sem hífen compostos: gira-sol madre-silva manda-chuva ponta-pé para-quedas para-quedista / pára-quedas pára-quedista !! girassol madressilva mandachuva pontapé paraquedas paraquedista

(=39) Com hífen bem-*: bemamigo bemágua bembloco bemcasa bemdedo bemeclipse bemégua bemfala bemgalo bemhumano bemiate bemíris bemjaula bemkoala bemlama bemmacaco bemnariz bemovni bemóculos bempasta bemquasar bemréptil bemsapo bemtatu bemurubu bemúnico bemvicunha bemwally bemxaxim bemyaya bemzero / bemacabado bemafortunado bemamado bemapessoado bemaventurado bemaventurança bemcomportado bemeducado bemestar bemfalante bemfeito bemhumorado bemmequer bemnascido bemquerer bemtevi bemvindo bemvisto !! bem-amigo bem-água bem-bloco bem-casa bem-dedo bem-eclipse bem-égua bem-fala bem-galo bem-humano bem-iate bem-íris bem-jaula bem-koala bem-lama bem-macaco bem-nariz bem-ovni bem-óculos bem-pasta bem-quasar bem-réptil bem-sapo bem-tatu bem-urubu bem-único bem-vicunha bem-wally bem-xaxim bem-yaya bem-zero / bem-acabado bem-afortunado bem-amado bem-apessoado bem-aventurado bem-aventurança bem-comportado bem-educado bem-estar bem-falante bem-feito bem-humorado bem-me-quer bem-nascido bem-querer bem-te-vi bem-vindo bem-visto bemol

(=40) Com hífen mal-AEIOUHL: mal-bloco mal-casa mal-dedo mal-fala mal-galo mal-jaula mal-koala mal-macaco mal-nariz mal-pasta mal-quasar mal-réptil mal-sapo mal-tatu mal-vicunha mal-wally mal-xaxim mal-yaya mal-zero / mal-criado mal-ditoso mal-feito mal-mandado mal-nascido mal-soante mal-visto / malhumor mallavado !! mal-amigo mal-água mal-eclipse mal-égua mal-iate mal-íris mal-ovni mal-óculos mal-urubu mal-único / mal-afortunado mal-estar mal-humorado mal-lavado / malcriado malditoso malfeito malmandado malmequer malnascido malsoante malvisto / malha malhação malharia malho


(=41) ab-reação ad-reação ob-repção sob-roda / abbloco addedo obbloco sobbloco / ab-reacção ab-reactivo ab-repticiamente ab-reptício ab-rogação ab-rogado ab-rogador ab-rogar ab-rogativo ab-rogatório ab-rogável / ad-rectal ad-renal ad-retal ad-rogação ad-rogador ad-rogar !! abreação adreação obrepção sobroda / ab-bloco ad-dedo ob-bloco sob-bloco / abreacção abreactivo abrepticiamente abreptício abrogação abrogado abrogador abrogar abrogativo abrogatório abrogável / adrectal adrenal adretal adrogação adrogador adrogar

(=41) Com hífen ab-BH: abbloco abhumano / ab-amigo ab-água ab-casa ab-dedo ab-eclipse ab-égua ab-fala ab-galo ab-iate ab-íris ab-jaula ab-koala ab-lama ab-macaco ab-nariz ab-ovni ab-óculos ab-pasta ab-quasar ab-réptil ab-sapo ab-tatu ab-urubu ab-único ab-vicunha ab-wally ab-xaxim ab-yaya ab-zero !! ab-bloco ab-humano / abamigo abágua abcasa abdedo abeclipse abégua abfala abgalo abiate abíris abjaula abkoala ablama abmacaco abnariz abovni abóculos abpasta abquasar abréptil absapo abtatu aburubu abúnico abvicunha abwally abxaxim abyaya abzero

(=41) Com hífen ad-DH: addedo adhumano / ad-amigo ad-água ad-bloco ad-casa ad-eclipse ad-égua ad-fala ad-galo ad-iate ad-íris ad-jaula ad-koala ad-lama ad-macaco ad-nariz ad-ovni ad-óculos ad-pasta ad-quasar ad-réptil ad-sapo ad-tatu ad-urubu ad-único ad-vicunha ad-wally ad-xaxim ad-yaya ad-zero !! ad-dedo ad-humano / adamigo adágua adbloco adcasa adeclipse adégua adfala adgalo adiate adíris adjaula adkoala adlama admacaco adnariz adovni adóculos adpasta adquasar adréptil adsapo adtatu adurubu adúnico advicunha adwally adxaxim adyaya adzero

(=41) Com hífen ob-BH: obbloco obhumano / ob-amigo ob-água ob-casa ob-dedo ob-eclipse ob-égua ob-fala ob-galo ob-iate ob-íris ob-jaula ob-koala ob-lama ob-macaco ob-nariz ob-ovni ob-óculos ob-pasta ob-quasar ob-réptil ob-sapo ob-tatu ob-urubu ob-único ob-vicunha ob-wally ob-xaxim ob-yaya ob-zero !! ob-bloco ob-humano / obamigo obágua obcasa obdedo obeclipse obégua obfala obgalo obiate obíris objaula obkoala oblama obmacaco obnariz obovni obóculos obpasta obquasar obréptil obsapo obtatu oburubu obúnico obúnico obvicunha obwally obxaxim obyaya obzero

(=41) Com hífen sob-BH: sobbloco sobhumano / sob-amigo sob-água sob-casa sob-dedo sob-eclipse sob-égua sob-fala sob-galo sob-iate sob-íris sob-jaula sob-koala sob-lama sob-macaco sob-nariz sob-ovni sob-óculos sob-pasta sob-quasar sob-réptil sob-sapo sob-tatu sob-urubu sob-único sob-vicunha sob-wally sob-xaxim sob-yaya sob-zero !! sob-bloco sob-humano / sobamigo sobágua sobcasa sobdedo sobeclipse sobégua sobfala sobgalo sobiate sobíris sobjaula sobkoala soblama sobmacaco sobnariz sobovni sobóculos sobpasta sobquasar sobréptil sobsapo sobtatu soburubu sobúnico sobvicunha sobwally sobxaxim sobyaya sobzero

----

(=91) destroier !! destróier destróieres

(=96) Meier !! Méier

(=92) Prefixo PARA-: parabrisa parabrisas parachoque parachoques parachuva parachuvas parafios parafogo parafogos paramuro paramuros paralama paralamas paraluz paraluzes pararaio pararraio pararaios parasol parassol parasóis paravento paraventos / pára-brisa pára-brisas pára-choque pára-choques pára-chuva pára-chuvas pára-fios pára-fogo pára-fogos pára-muro pára-muros pára-lama pára-lamas pára-luz pára-luzes pára-raio pára-raios pára-sol pára-sóis pára-vento pára-ventos párabrisa párabrisas párachoque párachoques párachuva párachuvas párafios párafogo párafogos páramuro páramuros páralama páralamas páraluz páraluzes páraraio párarraio páraraios párasol párassol párasóis páravento páraventos / para-quedas para-quedismo para-quedista !! para-brisa para-brisas para-choque para-choques para-chuva para-chuvas para-fogo para-fogos para-lama para-lamas para-luz para-luzes para-raio para-raios para-sol para-sóis para-vento para-ventos / para-águas paraquedas paraquedismo paraquedista

(=93) Prefixo RE-: re-edificação re-edificar re-edição re-editar re-educação re-educar re-eleger re-elegível re-eleição re-eleito re-embolsar re-embolso re-empossar re-encarnação re-encarnar re-encontrar re-encontro re-engenharia re-entrância re-entrante re-entrar re-enviar re-erguer re-escalonamento re-escalonar re-escrever re-escrito re-estruturação re-estruturar re-estudar re-exame re-examinar !! reedificação reedificar reedição reeditar reeducação reeducar reeleger reelegível reeleição reeleito reembolsar reembolso reempossar reencarnação reencarnar reencontrar reencontro reengenharia reentrância reentrante reentrar reenviar reerguer reescalonamento reescalonar reescrever reescrito reestruturação reestruturar reestudar reexame reexaminar / reanimar recado reintegrar reorganizar reunir

(=94) DIA -A- DIA: dia-a-dia dia-a-dias corpo-a-corpo !! dia a dia dia a dias corpo a corpo face a face

----

OK: extraí-lo agradecer-lhe-ei obedecer-nos no-lo mostrar-vo-lo-ei evita-se super-rápido superamigo extra-atmosférico furta-cor bate-boca? meio-termo? pró-reforma? apoia-se separando-as coloque-as terceira-idade programa-encrenca ponto-asterisco vídeo-aulas nao-alguem-se-habilita --separate-output não-interativo não-existentes evite-os Use-as retire-os write-only chame-as objetivistas-racionalistas histórico-sociais pombo-correio mestre-sala porta-bandeira grão-duque
`

    // (=36) Com hífen sem-*: semamigo semágua sembloco semcasa semdedo semeclipse semégua semfala semgalo semhumano semiate semíris semjaula semkoala semlama semmacaco semnariz semovni semóculos sempasta semquasar semréptil semsapo semtatu semurubu semúnico semvicunha semwally semxaxim semyaya semzero !! sem-amigo sem-água sem-bloco sem-casa sem-dedo sem-eclipse sem-égua sem-fala sem-galo sem-humano sem-iate sem-íris sem-jaula sem-koala sem-lama sem-macaco sem-nariz sem-ovni sem-óculos sem-pasta sem-quasar sem-réptil sem-sapo sem-tatu sem-urubu sem-único sem-vicunha sem-wally sem-xaxim sem-yaya sem-zero
    // (=36) Com hífen ex-*: examigo exágua exbloco excasa exdedo execlipse exégua exfala exgalo exhumano exiate exíris exjaula exkoala exlama exmacaco exnariz exovni exóculos expasta exquasar exréptil exsapo extatu exurubu exúnico exvicunha exwally exxaxim exyaya exzero !! ex-amigo ex-água ex-bloco ex-casa ex-dedo ex-eclipse ex-égua ex-fala ex-galo ex-humano ex-iate ex-íris ex-jaula ex-koala ex-lama ex-macaco ex-nariz ex-ovni ex-óculos ex-pasta ex-quasar ex-réptil ex-sapo ex-tatu ex-urubu ex-único ex-vicunha ex-wally ex-xaxim ex-yaya ex-zero / exaltar exílio externo


    //////////////////////////////////////////////////////////////////////////////

    // Ao adicionar prefixo terminado em consoante: ver regra =33
    // Ao adicionar prefixo terminado em U: ver regras =28, =27

    // Prefixos que SEMPRE levam hífen:
    // além
    // aquém
    // bem (indiretamente)
    // ex
    // grã
    // grão
    // pós
    // pré
    // pró
    // recém
    // sem
    // sota
    // soto
    // vice
    // vizo

    // Prefixos que sempre levavam hífem (regra antiga):
    // além
    // aquém
    // bem
    // co
    // ex
    // grã
    // grão
    // pára
    // pós
    // pré
    // pró
    // recém
    // sem

    // antiga:
    // Ad, ab, ob e sob das palavras iniciadas por r.
    // Ex.: ad-rogar, ab-rogar, ab-reptício, ob-repção, sob-roda.

    // Mudanças nos prefixos:
    // co- não se usa mais hífen, somente com co-H (co-autor -> coautor)
    // mal- nunca foi obrigatório e continua assim, ver PDF
    // pára- não existe mais este prefixo
    // novos prefixos com hífen obrigatório: sota, soto, vice, vizo


    //XXX prefixos perigosos: bi di
    // Foram removidos os prefixos de hífen obrigatório, tratados em =36
    // São eles: além- aquém- ex- grã- grão- pré- pró- pós- recém- sem- sota- soto- vice- vizo-
    // Foram removidos os prefixos com tratamente especial: bem- co- mal- pan- circum-

    const PREFIXOS = [
        "ab", "acro", "ad", "aero", "agro", "alvi", "alti", "anfi", "ante", "anti", "aqua", "aque",
        "arce", "arque", "arqueo", "arqui", "audio", "auto", "bi", "bio", "buco", "carbo",
        "carboni", "cardio", "centro", "cloro", "contra", "cripto", "cromo", "cromato", "crono",
        "cruci", "deca", "di", "eco", "eletro", "endo", "entre", "ergo", "etno", "exo", "extra",
        "fisio", "fito", "fono", "foto", "gastro", "geno", "geo", "hemi", "hepta", "hetero", "hexa",
        "hidro", "hiper", "hipno", "hipo", "homo", "infra", "inter", "intra", "iso", "justa",
        "lacto", "lati", "lipo", "longi", "macro", "maxilo", "maxi", "mecano", "mega", "meia",
        "melo", "meno", "meso", "meta", "metro", "micro", "mini", "mono", "morfo", "multi", "nano",
        "não", "necro", "neo", "neuro", "ob", "octo", "odonto", "oftalmo", "oligo", "orto", "osmo",
        "osteo", "oto", "oxi", "oxido", "paleo", "panto", "paqui", "penta", "petro", "picto",
        "pluri", "pneumo", "poli", "proto", "pseudo", "psico", "radio", "retro", "rodo", "semi",
        "sino", "sismo", "sob", "sobre", "sub", "super", "supra", "tecno", "tele", "termo", "tetra",
        "trans", "tri", "turbo", "ultra", "uni", "xilo", "zoo"
    ];

    function escapeRegExpLiteral(str) {
        return str.replace(/[.*+?^${}()|[\]\\]/g, "\\$&");
    }

    function joinAlternation(list) {
        return "(" + list.map(escapeRegExpLiteral).join("|") + ")";
    }

    function filterPrefixos(regexStr) {
        const re = new RegExp(regexStr);
        return PREFIXOS.filter((p) => re.test(p));
    }

    const regexPrefixos = joinAlternation(PREFIXOS);
    const regexPrefixosFimA = joinAlternation(filterPrefixos("a$"));
    const regexPrefixosFimE = joinAlternation(filterPrefixos("e$"));
    const regexPrefixosFimI = joinAlternation(filterPrefixos("i$"));
    const regexPrefixosFimO = joinAlternation(filterPrefixos("o$"));
    // const regexPrefixosFimU = joinAlternation(filterPrefixos("u$"));

    // prefixos que terminam em consoantes
    const regexPrefixosFimB = joinAlternation(filterPrefixos("b$"));
    const regexPrefixosFimD = joinAlternation(filterPrefixos("d$"));
    // const regexPrefixosFimL = joinAlternation(filterPrefixos("l$"));
    // const regexPrefixosFimM = joinAlternation(filterPrefixos("m$"));
    // const regexPrefixosFimN = joinAlternation(filterPrefixos("n$"));
    const regexPrefixosFimR = joinAlternation(filterPrefixos("r$"));
    const regexPrefixosFimS = joinAlternation(filterPrefixos("s$"));
    // const regexPrefixosFimX = joinAlternation(filterPrefixos("x$"));

    const regexPrefixosFimConsoante = joinAlternation(
        filterPrefixos("[b-df-hj-np-tv-z]$")
    );
    const regexPrefixosFimVogal = joinAlternation(
        filterPrefixos("[aeiouáéíóúâêôãõûü]$")
    );

    // Remoção de prefixos especiais para certas regras
    // $regex_prefixos_sem_mal = str_replace('|mal|','|',$regex_prefixos);
    // $regex_prefixos_fim_consoante_sem_mal = str_replace('|mal|','|',$regex_prefixos_fim_consoante);
    const regexPrefixosFimBSemSub = regexPrefixosFimB.replace("|sub", "");
    const regexPrefixosFimRSemInter = regexPrefixosFimR.replace("inter|", "");

    // Usado no i=42
    const LOCUCOES_LIST = [
        "a-fim-de",
        "a-fim-de-que",
        "a-olhos-vistos",
        "a-par-de",
        "abaixo-de",
        "acerca-de",
        "acima-de",
        "advogados?-do-diabo",
        "alma-danada",
        "ao-passo-que",
        "apesar-de",
        "aquando-de",
        "ar-comprimidos?",
        "ar-condicionados?",
        "arco-e-flechas?",
        "bicos?-de-papagaio",
        "bocas?-de-fogo",
        "bolas?-de-neve",
        "braços?-armados?",
        "brigas?-de-rua",
        "bumba-meu-boi",
        "burros?-de-carga",
        "cabeças?-de-vento",
        "cabeças?-duras?",
        "cada-um",
        "cafundó-de-judas",
        "cafés?-da-manhã",
        "cafés?-pretos?",
        "calcanhar(es)?-de-aquiles",
        "camisas?-de-vênus",
        "caso-a-caso",
        "chaves?-mestras?",
        "circuitos?-integrados?",
        "comum-de-dois",
        "contanto-que",
        "cor-de-açafrão",
        "cor-de-café-com-leite",
        "cor-de-vinho",
        "cão-de-guarda",
        "cães-de-guarda",
        "céu-da-boca",
        "danças?-do-ventre",
        "de-mais",
        "de-repente",
        "debaixo-de",
        "depois-de-amanhã",
        "deus-nos-acuda",
        "disse-me-disse",
        "ele-próprio",
        "em-cima",
        "enquanto-a",
        "face-a-face",
        "faz-de-contas",
        "fim-de-semana",
        "fins-de-semana",
        "finais-de-semana",
        "final-de-semana",
        "fogos?-de-santelmo",
        "folha-de-flandres",
        "frases?-feitas?",
        "genera(l|is)-de-divisão",
        "juiz(es)?-de-paz",
        "leva-e-traz",
        "logo-que",
        "mano-a-mano",
        "maria-vai-com-as-outras",
        "mãos?-de-ferro",
        "mãos?-de-obra",
        "não-me-toques",
        "nós-mesmos",
        "oficia(l|is)-de-dia",
        "olho-da-rua",
        "pau-a-piques?",
        "paus?-de-arara",
        "peitos?-do-pé",
        "ponto-a-ponto",
        "pontos?-de-exclamação",
        "pontos?-de-interrogação",
        "pontos?-de-venda",
        "ponto-e-vírgulas?",
        "pontos?-final",
        "por-baixo-de",
        "por-cima-de",
        "por-conseguinte",
        "por-isso",
        "pratos?-feitos?",
        "prisão-de-ventre",
        "pés?-de-chinelo",
        "pés?-de-moleque",
        "pés?-sujos?",
        "quanto-a",
        "quarto-crescentes?",
        "quarto-minguantes?",
        "quem-quer-que-seja",
        "ruas?-sem-saída",
        "salas?-de-jantar",
        "salve-se-quem-puder",
        "secretárias?-eletrônicas?",
        "sem-fim",
        "tomara-que-caia",
        "tuta-e-meia",
        "tão-somente",
        "visto-que",
        "à-parte",
        "à-parte-de",
        "à-toa",
        "à-vontade",
        "às-direitas",
        "águas?-de-rosas" // água-de-rosas não tá pegando por causa do \b+á
    ];

    const regexLocucoes = "(" + LOCUCOES_LIST.join("|") + ")";

    function escapeHtml(str) {
        return String(str)
            .replace(/&/g, "&amp;")
            .replace(/</g, "&lt;")
            .replace(/>/g, "&gt;")
            .replace(/"/g, "&quot;")
            .replace(/'/g, "&#039;");
    }

    function unaccent(str) {
        return String(str)
            .normalize("NFD")
            .replace(/[\u0300-\u036f]/g, "");
    }

    function formatReferences(acordoMap, errorNr) {
        if (!Object.prototype.hasOwnProperty.call(acordoMap, errorNr)) {
            return [];
        }

        // Compõe a lista de referências (no acordo) para esta palavra
        const refs = acordoMap[errorNr].split(/\s+/).filter(Boolean);
        const out = [];

        for (let i = 0; i < refs.length; i++) {
            const ref = refs[i];
            const m = ref.match(/^base-([ivx]+)(#p)?(\d+)?([a-z])?$/i);
            if (!m) continue;

            const refBase = m[1];
            const refPara = m[3];
            const refItem = m[4];

            const refLink = "/acordo/" + ref;
            let refText = "Base " + refBase.toUpperCase();
            if (refPara) refText += " §" + refPara;
            if (refItem) refText += " " + refItem;

            out.push('<a href="' + refLink + '">' + refText + "</a>");
        }

        return out;
    }

//////////////////////////////////////////////////////////////////////////////

    function grifa(rawText) {
        const regras = {};
        const acordo = {};
        const exemplos = {};
        const excecoes = {};

        let t = escapeHtml(CONFIG.debugText ? TEXTO_DEBUG : rawText);
        const err = '<span class="err">$&</span>';
        const w = "[a-záéíóúàâêôûãõüç]";

        function mark(patternStr, flags, ruleId) {
            const re = new RegExp(patternStr, flags);
            t = t.replace(re, function (match) {
                return "@" + ruleId + '<span class="err">' + match + "</span>";
            });
        }

////////////////////////////////////////////////////////////////////////////////////////////////////

        // @r1: Alfabeto passa a ter 26 letras, com K, Y e W.
        // -

////////////////////////////////////////////////////////////////////////////////////////////////////

        // Regra 18: Trema
        let i = 18;  // plural feminino
        regras[i] = "O trema foi extinto.";
        exemplos[i] = "aguentar cinquenta frequente linguiça pinguim tranquilo";
        excecoes[i] = "Nomes próprios estrangeiros e seus derivados: Müeller, mülleriano";
        acordo[i] = "base-i#p3 base-xiv";  // trema
        // Desc: Eliminação do trema em todos os casos que o Formulário de 1943 determinava.
        // Regra do trema: gue, gui, que, qui que tenham o u pronunciado. (pode ter acentos: lingüística)
        // Obs.: Usando uma regex mais exata pra não marcar nomes estrangeiros como Müeller.
        mark(w + "*[gq]ü[eéêií]" + w + "*", "giu", i);

////////////////////////////////////////////////////////////////////////////////////////////////////

        // Regra 19: ÔO
        i = 19;  // plural !feminino
        regras[i] = "Elimina-se o acento circunflexo das palavras terminadas em ÔO.";
        exemplos[i] = "abençoo enjoo voo zoo";
        acordo[i] = "base-ix#p1 base-ix#p8";  // paroxitonas
        mark(w + "+[ô]os?\\b", "giu", i);  // XXX precisa do [ô] pra separar do +, senão não casa...

        // Regra 20: ÊEM
        i = 20;  // plural !feminino
        regras[i] = "Elimina-se o acento circunflexo das palavras terminadas em ÊEM.";
        exemplos[i] = "creem deem leem veem";
        acordo[i] = "base-ix#p7";  // paroxitonas
        mark(w + "+[ê]em\\b", "giu", i);  // XXX precisa do [ê] pra separar do +, senão não casa...

////////////////////////////////////////////////////////////////////////////////////////////////////

        // Regra 21: ÉI, ÓI em paroxítonas
        i = 21;  // plural feminino
        regras[i] =
            "Elimina-se o acento agudo das paroxítonas com ditongos abertos ÉI e ÓI.";
        exemplos[i] = "assembleia asteroide boia heroico ideia geleia paranoico";
        excecoes[i] = 'Méier, destróier (<a href="/destroier">saiba mais</a>)';
        // $excecoes[$i] = 'destróier (<a href="/destroier">há controvérsia</a>), destróieres (proparoxítona), herói (oxítona)';
        acordo[i] = "base-ix#p3";  // paroxitonas
        // Exceção: palavras terminadas em “éis”, “éu(s)” e “ói(s)”: papéis, céu, troféus, dói, heróis.
        mark(w + "+éi(?!(s|er)\\b)" + w + "+", "giu", i);  // !*éis !Méier
        mark(w + "+ói(?!(s|er(es)?)\\b)" + w + "+", "giu", i);  // !*óis !destróier !destróieres
        // o \w+ no final garante que a palavra não termina em ói (dói), forçando paroxítonas
        // o (?!...) exclui as exceções de plural

////////////////////////////////////////////////////////////////////////////////////////////////////

        // Regra 22: Í, Ú após ditongo em paroxítonas
        i = 22;  // plural feminino
        regras[i] =
            "Elimina-se o acento agudo dos I e U tônicos depois de ditongos, nas paroxítonas.";
        exemplos[i] = "baiúca/baiuca feiúra/feiura Sauípe/Sauipe";
        acordo[i] = "base-x#p4";  // tonica
        // XXX talvez remover esse teste, tá muito fraco...
        // Desc: Nas paroxítonas, desaparece o acento agudo dos I e U tônicos depois de ditongos
        // Ex. Í, Ú: baiúca boiúna feiúra Sauípe cauíla
        // consoante + vogal + i|u + i|ú + letra + letra
        mark(
            w + "*[b-df-hj-np-tv-z][aeiou][iu][íú][b-df-hj-np-tv-z][aeiou]s?\\b",
            "giu",
            i
        );
        // $t = preg_replace("/$w+[iu][íú](ca|n[ao]|ra|la|nh[ao]|pe)s?\b/ui", "@$i$err", $t);
        // Será que nessa não era melhor adicionar na mão as possibilidades? Parece muito genérica
        // Seria legal um regex pra identificar paroxítonas, com todas as terminações possíveis (última sílada)

////////////////////////////////////////////////////////////////////////////////////////////////////

        // Regra 23: U tônico em verbos terminados em GUAR, QUAR, QUIR
        i = 23;  // plural !feminino
        regras[i] =
            "Elimina-se o acento agudo do U tônico de verbos terminados em GUAR, QUAR e QUIR.";
            // como enxaguar, obliquar e delinquir.
        exemplos[i] = "enxagúe/enxague_(tu) averigúe/averigue_(tu)";
        acordo[i] = "base-x#p7";  // tonica
        // Ex: flexão de aguar, averiguar, apaziguar, desaguar, enxaguar, obliquar e delinqüir
        // Desc: O “u” tônico de argüir e redargüir deixará de ser acentuado nas formas (tu) arguis/ redarguis, (ele) argui/ redargui, (eles) arguem/ redarguem.
        mark(w + "+[gq]ú(is|i|e|em)\\b", "giu", i);
        // Obs.: Essa regra é enorme no acordo, mas focando apenas nas mudanças do acento tônico, é só isso mesmo.

////////////////////////////////////////////////////////////////////////////////////////////////////

        // Regra 38: Sem hífen em compostos que perderam a noção de composição (antes da 24)
        i = 38;  // plural !feminino
        regras[i] =
            "Não se usa hífen: em expressões que perderam a noção de composição.";
        exemplos[i] =
            "girassol madressilva mandachuva pontapé paraquedas paraquedista";
        acordo[i] = "base-xv#p1";
        // INFO: deixar essa regra ANTES de: pára (=24)
        mark("\\bgira-(sol|sóis)\\b", "giu", i);
        mark("\\bmadre-silvas?\\b", "giu", i);
        mark("\\bmanda-chuvas?\\b", "giu", i);
        mark("\\bponta-pés?", "giu", i);  // Não usar \b por causa do é
        mark("\\bpara-qued" + w + "+", "giu", i);  // o pára-* é pego em =24

////////////////////////////////////////////////////////////////////////////////////////////////////

        // Regra 24: Acento diferencial em homógrafas
        i = 24;  // plural feminino
        regras[i] =
            "Elimina-se o acento diferencial em algumas palavras paroxítonas homógrafas.";
        exemplos[i] = "pára/para pêlo/pelo pólo/polo pêra/pera";
        excecoes[i] = "pôde, fôrma (facultativo), dêmos (facultativo)";
        acordo[i] = "base-ix#p9 base-ix#p6";
        // Atenção: o acento de “pôr” e “pôde” permanece. (pôr não é citado no acordo)
        // Ex.:
        // 	para (parar)
        // 	pela (pelar)
        // 	polo (substantivo)
        // 	pelo (pelar ou substantivo)
        // 	pera (fruta)
        // Exceção:
        // 	pôde
        //	pôr (base-viii §3, oxítona)
        // Facultativo:
        // 	fôrma
        // 	dêmos (presente do substantivo)
        mark("\\bpára\\b", "giu", i);
        mark("\\bp[éê]las?\\b", "giu", i);
        mark("\\bp[éêóô]los?\\b", "giu", i);
        mark("\\bpêr[ao]s?\\b", "giu", i);
        // acento facultativo
        // $t = preg_replace('/\bfôrmas?\b/ui'	, $fac, $t);
        // $t = preg_replace('/\bdêmos\b/ui'	, $fac, $t);

        // PÔR:
        // http://www.flip.pt/AcordoOrtográfico/TextodoAcordo/BaseVIIIDaacentuaçãográficadasoxítonas/tabid/522/Default.aspx
        // Base VIII - Observações
        // O ponto 3º desta base estipula a distinção, por meio de acentuação gráfica, entre pôr
        // (verbo)  e por (preposição), o que constituiu uma excepção em relação ao ponto em que
        // está inserido, mas também relativamente ao que é definido no ponto 9º da base IX, que
        // prevê a queda "[...] quer do acento agudo, quer do circunflexo, para distinguir palavras
        // paroxítonas que, tendo respetivamente vogal tónica/tônica aberta ou fechada, são
        // homógrafas de palavras proclíticas. Assim, deixam de se distinguir pelo acento gráfico:
        // para (á), flexão de parar, e para, preposição; pela(s) (é), substantivo e flexão de
        // pelar, e pela(s), combinação de per e la(s); pelo (é), flexão de pelar, e pelo(s) (ê),
        // substantivo ou combinação de per e lo(s); polo(s) (ó), substantivo, e polo(s), combinação
        // antiga e popular de por e lo(s); etc.". Esta excepção contraria também o que é
        // argumentado no ponto 5.4.1 da Nota Explicativa, uma vez que as razões invocadas para
        // eliminar os acentos nos outros casos poderiam aplicar-se com a mesma propriedade neste
        // caso: " a) Em primeiro lugar, por coerência com a abolição do acento gráfico já
        // consagrada pelo Acordo de 1945, em Portugal, e pela Lei n.º 5765, de 18 de Dezembro de
        // 1971, no Brasil, em casos semelhantes, como, por exemplo: acerto (ê), substantivo, e
        // acerto (é), flexão de acertar; acordo (ô), substantivo, e acordo (ó), flexão de acordar;
        // cor (ô), substantivo, e cor (ó), elemento da locução de cor; sede (ê) e sede (é), ambos
        // substantivos; etc.; b) Em segundo lugar, porque, tratando-se de pares cujos elementos
        // pertencem a classes gramaticais diferentes, o contexto sintáctico permite distinguir
        // claramente tais homógrafas."

////////////////////////////////////////////////////////////////////////////////////////////////////

        // Regra 25: Hífen antes de H
        i = 25;  // plural feminino
        regras[i] = "Usa-se hífen: quando o segundo elemento começa com H.";
        exemplos[i] = "pré-história super-homem";
        excecoes[i] =
            "Quando o segundo elemento perdeu o H inicial: desumano, desumidificar, inábil";
        acordo[i] = "base-xvi#p1a";
        // $t = preg_replace('/\b'.$regex_prefixos_sem_mal."h$w+/ui", "@$i$err", $t); // Exceção: malha, malho, ...
        mark("\\b" + regexPrefixos + "h" + w + "+", "giu", i);  // Exceção: malha, malho (MAL- já está fora de regexPrefixos)

////////////////////////////////////////////////////////////////////////////////////////////////////

        // Regra 26: Sem hífen após DES, IN e RE quando perdeu o H
        i = 26;  // plural feminino
        regras[i] =
            "Não se usa hífen: após os prefixos DES, IN e RE quando a palavra seguinte perdeu o H inicial.";
        exemplos[i] =
            "desumano desumidificar inábil inumano reidratação reabilitar";
        acordo[i] = "base-xvi#p1a";
        mark("\\bdes-?h" + w + "+", "giu", i);  // desH, des-H
        mark("\\bre-?h" + w + "+", "giu", i);  // reH, re-H
        mark("\\bin-h" + w + "+", "giu", i);  // in-H
        mark(
            "\\bin(?!haca|hambu|hame|huma\\b|haúma)h" + w + "+",
            "giu",
            i
        );
        // Exceção: inhaca inhambu inhame inhuma inhaúma

////////////////////////////////////////////////////////////////////////////////////////////////////

        // Regra 27: Hífen com vogal idêntica
        i = 27;  // plural feminino
        regras[i] =
            "Usa-se hífen: se o prefixo termina com a mesma vogal que inicia a palavra seguinte.";
        exemplos[i] =
            "auto-observação contra-almirante micro-ondas micro-organismo semi-interno";
        excecoes[i] =
            'Prefixo CO-: coordenar, cooperar, cooperação, cooptar, coocupante. Prefixo RE-: reeleger, reenviar, reescrever (<a href="/prefixo-re">saiba mais</a>)';
        acordo[i] = "base-xvi#p1b";
        //XXX restringir busca aos prefixos não perigosos, ou não precisa?
        // Nota: Lembre-se das vogais acentuadas
        // Ex.: anti-ibérico, auto-observação, contra-almirante, infra-axilar, micro-onda,
        // micro-organismo, semi-interno, supra-auricular
        mark("\\b" + regexPrefixosFimA + "[aáâ]" + w + "+", "giu", i);  // contra-água
        mark("\\b" + regexPrefixosFimE + "[eéê]" + w + "+", "giu", i);  // entre-égua
        mark("\\b" + regexPrefixosFimI + "[ií]" + w + "+", "giu", i);  // multi-íris
        mark("\\b" + regexPrefixosFimO + "[oóô]" + w + "+", "giu", i);  // micro-ônibus
        // Não há nenhum prefixo terminado em U

////////////////////////////////////////////////////////////////////////////////////////////////////

        // Regra 29: Prefixo em vogal + consoante diferente de H, R ou S
        i = 29;  // plural feminino
        regras[i] =
            "Não se usa hífen: se o prefixo termina em vogal e a palavra seguinte inicia por consoante diferente de H, R ou S.";
        exemplos[i] = "autopeça coprodução geopolítica microcomputador seminovo";
        excecoes[i] =
            "Prefixos que sempre levam hífen: pré-, pró-, sota-, soto-, vice-, vizo-";
        acordo[i] = "base-xvi";
        // Ex.: anteprojeto, antipedagógico, autopeça, autoproteção, coprodução, geopolítica,
        // microcomputador, pseudomédico, semicírculo, semideus, seminovo, ultramoderno.
        mark(
            "\\b" + regexPrefixosFimVogal + "-[bcdfgjklmnpqtvwxyz]" + w + "+",
            "giu",
            i
        );

////////////////////////////////////////////////////////////////////////////////////////////////////

        // Regra 30: Prefixo em vogal + R ou S (dobramento)
        i = 30;  // plural feminino
        regras[i] =
            "Não se usa hífen: se o prefixo termina em vogal e a palavra seguinte inicia por R ou S. Além disso, o R e o S são dobrados.";
        exemplos[i] = "antirrugas antissocial contrarregra minissaia ultrassom";
        excecoes[i] =
            "Prefixos que sempre levam hífen: pré-, pró-, sota-, soto-, vice-, vizo-";
        acordo[i] = "base-xvi#p2a";
        // Ex.: antirrábico, antirracismo, antirreligioso, antirrugas, antissocial, biorritmo,
        // contrarregra, contrassenso, cosseno, infrassom, georreferência, microssistema, minissaia,
        // microrregião, multissecular, neorrealismo, neossimbolista, semirreta, ultrarresistente,
        // ultrassom.
        mark("\\b" + regexPrefixosFimVogal + "-[rs]" + w + "+", "giu", i);

        // Pega erros do usuário: tirou o hífen mas não dobrou o RR/SS, exemplo: antirugas minisaia
        // Ver análise em: RR e SS nao dobrados.txt
        // TODO: georeferência (tem RR ou não - termo não cadastrado na ABL)
        // Prefixos 100% OK:
        const p100 =
            "extra hepta hexa infra intra justa meia supra ultra alvi anti arqui carboni cruci longi mini multi pluri uni arqueo audio buco cardio tecno";
        // Prefixos com exceções de uma sílaba (decare, arcere, telese) (vide $w+ na regex)
        const p1Silaba = " deca arce tele alti agro centro turbo";
        // Prefixos com poucas exceções
        const pPoucas = " mega tetra sobre hemi maxi semi micro";
        const regexTemp = "(" + (p100 + p1Silaba + pPoucas).split(/\s+/).map(escapeRegExpLiteral).join("|") + ")";

        mark("\\b" + regexTemp + "[rs][aáâeéêiíoóôuú]" + w + "+", "giu", i);
        mark("\\b" + regexTemp + "[rs][aáâeéêiíoóôuú]" + w + "+", "giu", i);
        mark("\\b(contra|ante|neo)s[aáâeéêiíoóôuú]" + w + "+", "giu", i);  // PREFIXOs*
        mark("\\bcontrar[aáâeéêoóôuú]" + w + "+", "giu", i);  // !contrari*
        mark("\\banter[áâeéêoóôuú]" + w + "+", "giu", i);  // !anteral !anteri*
        mark("\\bautoret" + w + "+", "giu", i);  // pega: autoretrato
        mark("\\bneor(?!ama|ina)[aáâeéêiíoóôuú]" + w + "+", "giu", i);  // !neorama !neorina
        mark(
            "\\bbio(?!rana|rexist|s[oó]fi)[rs][aáâeéêiíoóôuú]" + w + "+",  // !biorana !biorexist* !biose !biosofia !biosófico
            "giu",
            i
        );
        mark("\\bcosenos?", "giu", i);  // !coseno

////////////////////////////////////////////////////////////////////////////////////////////////////

        // Regra 28: Prefixo em vogal + vogal diferente
        i = 28;  // plural feminino
        regras[i] =
            "Não se usa hífen: se o prefixo termina em vogal e a palavra seguinte inicia por vogal diferente.";
        exemplos[i] = "antiaéreo autoajuda autoescola infraestrutura";
        excecoes[i] =
            "Prefixos que sempre levam hífen: pré-, pró-, sota-, soto-, vice-, vizo-";
        acordo[i] = "base-xvi#p2b";
        // Nota: Isso uniformiza várias exceções antes existentes.
        // Nota: Lembre-se das vogais acentuadas
        mark("\\b" + regexPrefixosFimA + "-[eéêiíoóôuú]" + w + "+", "giu", i);
        mark("\\b" + regexPrefixosFimE + "-[aáâiíoóôuú]" + w + "+", "giu", i);
        mark("\\b" + regexPrefixosFimI + "-[aáâeéêoóôuú]" + w + "+", "giu", i);
        mark("\\b" + regexPrefixosFimO + "-[aáâeéêiíuú]" + w + "+", "giu", i);
        // Não há nenhum prefixo terminado em U

////////////////////////////////////////////////////////////////////////////////////////////////////

        // Regra 31: Prefixo em consoante + vogal
        i = 31;  // plural feminino
        regras[i] =
            "Não se usa hífen: se o prefixo termina em consoante e a palavra seguinte inicia por vogal.";
        exemplos[i] = "hiperativo interestadual superinteressante";
        excecoes[i] =
            "Prefixos BEM-, MAL- e aqueles que sempre levam hífen: além-, aquém-, ex-, pós-, recém-, sem-";
        acordo[i] = "base-xvi#p1d";
        // Nota: Lembre-se das vogais acentuadas
        // Ex.: hiperacidez, hiperativo, interescolar, interestadual, interestelar, interestudantil,
        // superamigo, superaquecimento, supereconômico, superexigente, superinteressante,
        // superotimismo.
        // Exceção: mal-A usa hífen (=40) mas MAL- já está fora de $regex_prefixos*
        // $t = preg_replace('/\b'.$regex_prefixos_fim_consoante_sem_mal."-[aáâeéêiíoóôuú]$w+/ui", "@$i$err", $t);
        mark(
            "\\b" + regexPrefixosFimConsoante + "-[aáâeéêiíoóôuú]" + w + "+",
            "giu",
            i
        );

////////////////////////////////////////////////////////////////////////////////////////////////////

        // Regra 32: Mesma consoante
        i = 32;  // plural feminino
        regras[i] =
            "Usa-se hífen: se o prefixo termina com a mesma consoante que inicia a palavra seguinte.";
        exemplos[i] = "hiper-reacionário inter-racial super-resistente";
        acordo[i] = "base-xvi#p1d";
        // Desc: Se o primeiro elemento termina por consoante igual à que inicia o segundo, usa-se o hífen.
        // Regra resumida (um pedaço): Há hífen em palavras formadas pelos prefixos hiper, inter e super quando combinados com elementos iniciados por r.
        // Ex.: hiper-requintado, inter-racial, inter-regional, mal-limpo, sub-bibliotecário,
        // super-racista, super-reacionário, super-resistente, super-romântico.
        mark("\\b" + regexPrefixosFimB + "b" + w + "+", "giu", i);  // ab- ob- sob- (=41) sub- (=34)
        mark("\\b" + regexPrefixosFimD + "d" + w + "+", "giu", i);  // ad- (=41)
        // $t = preg_replace('/\b'.$regex_prefixos_fim_l."l$w+/ui", "@$i$err", $t); // só mal- já tem em =40
        // $t = preg_replace('/\b'.$regex_prefixos_fim_m."m$w+/ui", "@$i$err", $t); // circum- (=35)
        // $t = preg_replace('/\b'.$regex_prefixos_fim_n."n$w+/ui", "@$i$err", $t); // pan- (=35)
        mark("\\b" + regexPrefixosFimS + "s" + w + "+", "giu", i);  // pós- (=36) e trans
        // Prefixos com final R: inter- precisa de cuidados adicionais para evitar falsos-positivos
        mark("\\b" + regexPrefixosFimRSemInter + "r" + w + "+", "giu", i);  // hiper- super-
        mark("\\binter(?!regno|rog|romp|rupç|rupt)r" + w + "+", "giu", i);  // inter-
        // Prefixos perigosos (de fora da listagem padrão) que aqui é seguro de checar
        mark("\\bsemm" + w + "+", "giu", i);  // sem-
        mark("\\bexx" + w + "+", "giu", i);  // ex-

////////////////////////////////////////////////////////////////////////////////////////////////////

        // Regra 33: Consoante diferente
        i = 33;  // plural feminino
        regras[i] =
            "Não se usa hífen: se o prefixo termina em consoante diferente da que inicia a palavra seguinte.";
        exemplos[i] = "hipermercado intermunicipal superproteção subchefe";
        excecoes[i] =
            "Segunda palavra iniciada por H e prefixos que sempre levam hífen: além-, aquém-, ex-, pós-, recém-, sem-";
        acordo[i] = "base-xvi";
        // Exceção: Lembre-se que o H sempre puxa o hífen (o H foi removido das listas seguintes)
        mark(
            "\\b" + regexPrefixosFimD + "-[bcfgjklmnpqrstvwxyz]" + w + "+",
            "giu",
            i
        );
        // $t = preg_replace('/\b'.$regex_prefixos_fim_l."-[bcdfgjkmnpqrstvwxyz]$w+/ui", "@$i$err", $t); // mal- (=40)
        // $t = preg_replace('/\b'.$regex_prefixos_fim_m."-[bcdfgjklnpqrstvwxyz]$w+/ui", "@$i$err", $t); // bem- circum- (=35)
        // $t = preg_replace('/\b'.$regex_prefixos_fim_n."-[bcdfgjklmpqrstvwxyz]$w+/ui", "@$i$err", $t); // pan- (=35)
        mark(
            "\\b" + regexPrefixosFimR + "-[bcdfgjklmnpqstvwxyz]" + w + "+",  // hiper- inter- super-
            "giu",
            i
        );
        mark(
            "\\b" + regexPrefixosFimS + "-[bcdfgjklmnpqrtvwxyz]" + w + "+",  // pós- (=36) e trans
            "giu",
            i
        );
        // B: Prefixo SUB- tem sua própria regra em =34
        mark(
            "\\b" + regexPrefixosFimBSemSub + "-[cdfgjklmnpqrstvwxyz]" + w + "+",  // ab- ob- sob- (=41)
            "giu",
            i
        );

////////////////////////////////////////////////////////////////////////////////////////////////////

        // Regra 34: SUB- + B, H ou R
        i = 34;  // plural feminino
        regras[i] = "Usa-se hífen: no prefixo SUB- seguido de B, H ou R.";
        exemplos[i] = "sub-bloco sub-humano sub-região sub-reino";
        acordo[i] = "base-xvi#p1a base-xvi#p1d";
        // Desc: O prefixo “sub-” se liga com hífen a “b”, “h” e “r”
        // Ex.: sub-bloco, sub-humano, sub-hepático, sub-região, sub-reino.
        mark("\\bsub[bhr]" + w + "+", "giu", i);  // sub-BHR
        mark("\\bsub-[cdfgjklmnpqstvwxyz]" + w + "+", "giu", i);  // sub-!BHR

////////////////////////////////////////////////////////////////////////////////////////////////////

        // Regra 35: CIRCUM- e PAN- + vogal, H, M ou N
        i = 35;  // plural feminino
        regras[i] =
            "Usa-se hífen: nos prefixos CIRCUM- e PAN- seguidos de vogal, H, M ou N.";
        exemplos[i] =
            "circum-escolar circum-navegação pan-americano pan-negritude";
        acordo[i] = "base-xvi#p1c";
        // Desc: Os prefixos “circum-” e “pan-” se ligam com hífen a vogal, “h”, “m” e “n”
        // Nota: Lembre-se das vogais acentuadas
        // Ex.: circum-escolar, circum-navegação, pan-americano, pan-mágico, pan-negritude.
        mark("\\bcircum[aáâeéêiíoóôuúhmn]" + w + "+", "giu", i);
        mark(
            // panAEIOUHMN // XXX regra perigosa, pode pegar várias palavras comuns
            "\\bpan(?!aceia|amá|amenh|amense|arício|ariz|ela|egíric|elinha|eton|if[íi]c|or[âa]m)[aáâeéêiíoóôuúhmn]" +
            w +
            "+",
            "giu",
            i
        );
        mark(
            "\\b(circum|pan)-[^aáâeéêiíoóôuúhmn]" + w + "+",  // pan/circum-!AEIOUHMN
            "giu",
            i
        );

////////////////////////////////////////////////////////////////////////////////////////////////////

        // Regra 36: Prefixos com hífen obrigatório
        i = 36;  // plural feminino
        regras[i] =
            "Usa-se hífen: nos prefixos além-, aquém-, ex-, grã-, grão-, pré-, pró-, pós-, recém-, sem-, sota-, soto-, vice- e vizo-.";
        exemplos[i] =
            "além-túmulo ex-mulher pré-escola pós-graduação recém-casado sem-teto vice-prefeito";
        acordo[i] = "base-xv#p2 base-xv#p5 base-xvi#p1e base-xvi#p1f";
        // Desc: Prefixos que sempre levam hífen: além, aquém, ex, grã, grão, pré, pró, pós, recém, sem, sota, soto, vice, vizo
        // Nota: não estou casando ex- e sem- (muito genéricos)
        mark("\\balém" + w + "+", "giu", i);  // sem exceções
        mark("\\baquém" + w + "+", "giu", i);  // sem exceções
        // $t = preg_replace("/\bex[^-$W]$w+/ui", "@$i$err", $t); // XXX muitas exceções, não rola
        mark("\\bgrã[a-np-záéíóúàâêôûãõüç]" + w + "+", "giu", i);  // sem exceções / confunde com grão
        mark("\\bgrão" + w + "+", "giu", i);  // sem exceções
        mark(
            // Exceção: prédica prédio prélio préstimo préstito prévio prévia
            "\\bpré(?!dica|dio|lio|stimo|stito|vi[oa])" + w + "+",
            "giu",
            i
        );
        mark(
            // Exceção: prócer prócere próclise pródigo pródiga pródromo prófase prófugo prófuga
            // prógnato prólogo própole própolis próprio própria próspero próspera próstata prótese
            // próton próvido próvida próximo próxima
            "\\bpró(?!cer|cere|clise|dig[oa]|dromo|fase|fug[oa]|gnato|logo|pole|polis|pri[oa]|sper[oa]|stata|tese|ton|vid[oa]|xim[oa])" +
            w +
            "+",
            "giu",
            i
        );
        mark("\\bpós(?!tero|tumo)" + w + "+", "giu", i);  // Exceção: póstero póstumo
        mark("\\brecém" + w + "+", "giu", i);  // sem exceções
        // $t = preg_replace(  "/\bsem[^-$W]$w+/ui", "@$i$err", $t); // XXX muitas exceções, não rola
        mark("\\bsota(?!(que|vento)s?\\b)" + w + "+", "giu", i);  // Exceção: sotaque sotavento
        mark("\\bsoto(?!por\\b)" + w + "+", "giu", i);  // Exceção: sotopor
        mark("\\bvice(?!jar\\b|jantes?\\b)" + w + "+", "giu", i);  // Exceção: vicejar, vicejante
        mark("\\bvizo" + w + "+", "giu", i);  // sem exceções

////////////////////////////////////////////////////////////////////////////////////////////////////

        // Regra 37: CO- somente com H
        i = 37;  // plural feminino
        regras[i] = "Usa-se hífen: no prefixo CO- somente quando seguido de H.";
        exemplos[i] = "co-herdeiro coautor coeditor cooperativa";
        acordo[i] = "base-xvi#p2b base-xvi#p1a base-xvi#p1b";
        mark("\\bco-[a-gi-záéíóúàâêôûãõüç]" + w + "+", "giu", i);  // co-^h
        mark("\\bcoh" + w + "+", "giu", i);

////////////////////////////////////////////////////////////////////////////////////////////////////

        // Regra 39: BEM- sempre com hífen
        i = 39;  // plural feminino
        regras[i] = "Usa-se hífen: no prefixo BEM-, sempre.";
        exemplos[i] =
            "bem-amado bem-casado bem-estar bem-feito bem-humorado bem-me-quer bem-te-vi bem-vindo";
        acordo[i] = "base-xv#p4";
        // Desc: O prefixo bem- leva hífen sempre (ao contrário de mal, pois M só vem antes de P e B)
        mark("\\bbem(?!ol\\b)" + w + "+", "giu", i);  // Exceção: bemol

////////////////////////////////////////////////////////////////////////////////////////////////////

        // Regra 40: MAL- seguido de vogal, H ou L
        i = 40;  // plural feminino
        regras[i] =
            "Usa-se hífen: no prefixo MAL- quando seguido por vogal, H ou L.";
        exemplos[i] =
            "mal-amado mal-estar mal-humorado mal-lavado malcriado malfeito malmequer";
        acordo[i] = "base-xv#p4";
        // Desc: O prefixo mal- leva hífen quando seguido por vogal ou H e L (considerando que os termos formem uma unidade sintagmática e semântica)
        mark("\\bmal-[bcdfgjkmnpqrstvwxyz]" + w + "+", "giu", i);  // separado de consoante (!HL) é erro
        mark("\\bmal(?!ha|ho)h" + w + "+", "giu", i);  // grudado com H é erro (!malha* !malho*)
        mark("\\bmall" + w + "+", "giu", i);  // grudado com L é erro (L-L)
        //TODO grudado com vogal (muitos falsos-positivos: mala, maloca, maligno, fica difícil)

////////////////////////////////////////////////////////////////////////////////////////////////////

        // Regra 41: AB-, AD-, OB-, SOB- antes de R
        i = 41;
        regras[i] =
            "Os prefixos AB-, AD-, OB- e SOB- perderam o hífen obrigatório antes de R.";
        acordo[i] = "base-xvi";
        mark("\\b(ab|ad|ob|sob)-r" + w + "+", "giu", i);

        // Dicionário ABL, 2ª edição:
        // 9º Quando o 1º elemento termina por b- (ab-, ob- sob-, sub-), d- (ad-) e o segundo elemento começa por b e r:
        // ad-renal, ad-referendar, ab-rupto, sub-reitor, sub-bar, sub-réptil, sub-bélico, sub-bosque, sub-rogar, sob-rogar.

        // Obs.: adrenalina, adrenalite e afins já são exceções consagradas pelo uso. Ab-rupto é preferível a abrupto.

        // Por outro lado, o texto legal prevê o hífen nas formações em que o prefixo termina em r,
        // quando combinado com elementos iniciados por r, mas não prevê os casos em que o primeiro
        // elemento termina em consoante oclusiva (ex.: ab-, ad-, ob-, sob-, sub-) e o segundo
        // elemento se inicia por r (ex.: ab-reacção, ad-reacção, ob-repção, sob-rojar,
        // sub-reptício) |cf. Acordo de 1945, Base XXIX, 6.º e 7.º|. Para que seja mantida a
        // pronúncia rr do segundo elemento, terá de manter-se o hífen. De outro modo, a consoante r
        // ligar-se-á à consoante que a precede e passará de vibrante velar /R/ (ex.: sub-reptício
        // /subR/), como na palavra carro, a vibrante alveolar /r/ (ex.: subreptício /subr/]), como
        // na palavra caro.
        // http://www.flip.pt/AcordoOrtográfico/TextodoAcordo/BaseXVIDohífennasformações/tabid/530/Default.aspx - Base XVI - Observações

////////////////////////////////////////////////////////////////////////////////////////////////////

        // Regra 42: Locuções
        i = 42;  // plural
        regras[i] =
            "Não se usa hífen: nas locuções substantivas, adjetivas, pronominais, adverbiais, prepositivas e conjuncionais.";
        exemplos[i] = "calcanhar_de_aquiles cão_de_guarda ponto_e_vírgula";
        excecoes[i] =
            "Palavras já consagradas pelo uso: água-de-colônia, arco-da-velha, côr-de-rosa, mais-que-perfeito, pé-de-meia, ao deus-dará, à queima-roupa";
        acordo[i] = "base-xv#p6";
        mark("\\b" + regexLocucoes, "giu", i);

        // guarda* !guardar* guardachuva guardaroupa, tudo errado, deve ter hífen. Exceção verbo
        // guardar e derivados (guardado, guardei, guardaria)

        // outros prefixos: ano-luz, arcebispo-bispo, arco-íris, decreto-lei, és-sueste,
        // médico-cirurgião, rainha-cláudia, tenente-coronel, tio-avô, turma-piloto; alcaide-mor,
        // amor-perfeito, guarda-noturno, mato-grossense, norte-americano, porto-alegrense,
        // sul-africano; afro-asiático, afro-luso-brasileiro, azul-escuro, luso-brasileiro,
        // primeiro-ministro, primeiro-sargento, primo-infeção, segunda-feira; conta-gotas,
        // finca-pé, guarda-chuva.

        // Os compostos do tipo verbo + substantivo são geralmente hifenizados (ex.: corta-vento,
        // guarda-roupa, lava-louça, tapa-olhos, etc.), como aliás se verifica no exemplário do
        // ponto 1º. Em observação a este ponto, o texto do acordo prevê, no entanto, a queda do
        // hífen em mandachuva e paraquedas, considerando que, nestes dois casos, se perdeu "a noção
        // de composição”, contrariando assim a tradição lexicográfica (portuguesa e brasileira),
        // que maioritariamente regista estes vocábulos hifenizados.

////////////////////////////////////////////////////////////////////////////////////////////////////

        // Regras específicas 91..96

        i = 91;  // Ver =96, que é idêntico
        regras[i] =
            'A palavra destróier é controversa, porém acentuada segundo o VOLP. <br>Leia os detalhes em <a href="/destroier">' +
            CONFIG.myDomain +
            "/destroier</a>";
        // $t = preg_replace("/\bdestr[óo]ier\b/ui", "@$i$err", $t);  // destróier destroier
        mark("\\bdestroier\\b", "giu", i);

        i = 92;
        regras[i] =
            'Expressões de composição com o prefixo PARA- continuam hifenizadas, exceto paraquedas. <br>Leia os detalhes em <a href="/prefixo-para">' +
            CONFIG.myDomain +
            "/prefixo-para</a>";
        // Usando também o (incorreto) prefixo pára (com acento) pra pegar mais palavras
        // $t = preg_replace("/\bp[áa]ra-(?!qued)[bcdfgjklmnpqrstvwxyz]$w+\b/ui", "@$i$err", $t); // para-lama
        mark(
            "\\bp[áa]ra(brisas?|choques?|chuvas?|fios|fogos?|lamas?|luz(es)?|muros?|r?raios?|s?s(ol|óis)|ventos?)\\b",
            "giu",
            i
        );
        // $t = preg_replace("/\bp[áa]rarr$w+\b/ui", "@$i$err", $t); // tem muita palavra com prefixo pararr no VOLP
        // $t = preg_replace("/\bp[áa]rass(?!imp)$w+\b/ui", "@$i$err", $t); // tem muita palavra com prefixo parass no VOLP

        i = 93;
        regras[i] =
            'Palavras com o prefixo RE- seguido de E não levam hífen, são exceção à regra. <br>Leia os detalhes em <a href="/prefixo-re">' +
            CONFIG.myDomain +
            "/prefixo-re</a>";
        mark("\\bre-e" + w + "+\\b", "giu", i);

        i = 94;
        regras[i] =
            "As locuções dia-a-dia e corpo-a-corpo não são consideradas 'exceções já consagradas pelo uso', segundo o VOLP. <br>Leia os detalhes em <a href=\"/dia-a-dia\">" +
            CONFIG.myDomain +
            "/dia-a-dia</a>";
        mark("\\b(dia-a-dias?|corpo-a-corpo)\\b", "giu", i);
        // http://www.kplus.com.br/materia.asp?co=238&rv=Gramatica

        // Sem hífen: gota-a-gota passo-a-passo lado-a-lado ponto-a-ponto face-a-face uma-a-uma
        // boca-a-boca dia-a-dia corpo-a-corpo


        // $i=95; // xv#p6  exceção xv#p3
        // $regras[$i] = "O uso do hífen em locuções ainda aguarda uma definição oficial sobre sua grafia. <br>Leia os detalhes em <a href=\"/locucoes\">$my_domain/locucoes</a>";
        // $t = preg_replace("/\bre-?e$w+\b/ui", "@$i$err", $t);

        // água-de-colónia, arco-da-velha, cor-de-rosa, mais-que-perfeito, pé-de-meia, ao deus-dará,
        // à queima-roupa


        i = 96;  // Ver =91, que é idêntico
        regras[i] =
            'A palavra Méier é controversa, porém acentuada segundo o VOLP. <br>Leia os detalhes em <a href="/meier">' +
            CONFIG.myDomain +
            "/meier</a>";
        mark("\\bMeier\\b", "gu", i);  // Meier


////////////////////////////////////////////////////////////////////////////////////////////////////

        // minha formatação
        if (CONFIG.debugText) {
            t = t.replace(/^----$/gmu, "<hr>");
            t = t.replace(/ !! (.*)/gmu, '<br><span class="ok">$1</span>'); // fundo verde no texto ok
        }

        // Extrai a lista de palavras erradas
        const results = [];
        const extractRe = /@(\d\d)<span class="err">([^<@].*?)<\/span>/gu;
        let m;
        while ((m = extractRe.exec(t)) !== null) {
            results.push({
                full: m[0],
                errorNr: m[1],
                word: m[2]
            });
        }

        // Ordena alfabeticamente as palavras erradas
        results.sort(function (a, b) {
            const sa = unaccent(a.word).toLowerCase();
            const sb = unaccent(b.word).toLowerCase();
            if (sa === sb) return 0;
            return sa < sb ? -1 : 1;
        });

        // Guarda resultado num array novo
        const wordList = {};

        // extrai palavra/num, unique
        const nr = results.length;
        for (let j = 0; j < results.length; j++) {
            const item = results[j];
            wordList[item.word] = item.errorNr;
        }

        const uniqueWords = Object.keys(wordList);

        // Formata lista de palavras erradas
        let wordListItemsHtml = "";
        for (let j = 0; j < uniqueWords.length; j++) {
            const word = uniqueWords[j];
            const errorNr = wordList[word];

            // Se tem alguma referência, adiciona parágrafo novo
            const refArr = formatReferences(acordo, errorNr);
            const refHtml = refArr.length
                ? '<p class="acordo-ref">Referência oficial do Acordo Ortográfico: ' +
                refArr.join(", ") +
                "</p>"
                : "";

            // Exemplos
            let exemplosHtml = "";
            if (Object.prototype.hasOwnProperty.call(exemplos, errorNr)) {
                const exemplosText = exemplos[errorNr]
                    .trim()
                    .replace(/ /g, ", ")
                    .replace(/_/g, " ");
                exemplosHtml =
                    '<p class="exemplos">Exemplos: ' + exemplosText + ".</p>";
            }

            // Exceções
            let excecoesHtml = "";
            if (Object.prototype.hasOwnProperty.call(excecoes, errorNr)) {
                const excecoesText = excecoes[errorNr].trim();
                excecoesHtml =
                    '<p class="excecoes">Exceções: ' + excecoesText + ".</p>";
            }

            // Regra
            const ruleIdBadge = CONFIG.debug
                ? ' <span class="debug">=' + errorNr + "</span>"
                : "";
            const regraHtml =
                '<p class="regra">' + regras[errorNr] + ruleIdBadge + "</p>";

            // Adiciona a palavra e sua descrição à lista de palavras
            wordListItemsHtml +=
                "<dt>" +
                word +
                "</dt><dd>" +
                regraHtml +
                exemplosHtml +
                excecoesHtml +
                refHtml +
                "</dd>";
        }

        const wordListDlHtml = "<dl>" + wordListItemsHtml + "</dl>";

        // XXX xunxo
        // Insere o texto do erro na classe
        // Injeta atributos title nas marcações @NN<span class="err">
        for (let k = 18; k < 45; k++) {
            if (regras[k]) {
                const reTitle = new RegExp("@" + k + '(<span class="err")>', "gu");
                t = t.replace(reTitle, "$1" + ' title="' + escapeHtml(regras[k]) + '">');
            }
        }
        for (let k = 90; k < 99; k++) {  // specific words: >90
            if (regras[k]) {
                const shortErr = regras[k].replace(/\. .*/, ".");  // Remove "Leia os detalhes em LINK"
                const reTitle90 = new RegExp("@" + k + '(<span class="err")>', "gu");
                t = t.replace(
                    reTitle90,
                    "$1" + ' title="' + escapeHtml(shortErr) + '">'
                );
            }
        }
        t = t.replace(/@\d\d(<span class="err")>/gu, "$1>");  // remove caso ainda tenha sobrado algum

        // Conta ocorrências de palavras únicas
        const nrUniq = uniqueWords.length;

        const img =
            nrUniq === 1
            ? '<img src="quase.jpg" class="animal">'
            : '<img src="ops' +
            (Math.floor(Math.random() * 2) + 1) +
            '.jpg" class="animal">';
            // http://flickr.com/photos/lajardi/463885139/

        const wordListHeadline =
            nrUniq === 1
            ? "<h2>Quase!<br>Encontrei só uma palavra incorreta:</h2>"
            : "<h2>Ops!<br>Encontrei " + nrUniq + " palavras incorretas:</h2>";

        let wordListHtml =
            img +
            '<div id="wordlist">' +
            wordListHeadline +
            " " +
            wordListDlHtml +
            "</div>";

        if (CONFIG.debugText) {
            wordListHtml = "";  // Hides to unpollute output
        }

        let html = "";
        if (nr > 0) {
            const header =
                nr === 1
                ? "<hr><h2>Marquei a palavra incorreta em seu texto:</h2>"
                : "<hr><h2>Marquei as palavras incorretas em seu texto:</h2>";

            // DIVão
            const tComBr = t.replace(/\r\n|\r|\n/g, "<br>\n");  // preserve original line breaks from the user text
            html =
                wordListHtml +
                "\n" +
                '<div id="grifado">' +
                header +
                '\n<div id="grifado-texto">' +
                tComBr +
                '</div><p class="mini dica">Dica: Aponte o mouse na palavra marcada para ver qual a regra ela quebrou.</p></div><hr>\n';
        }

        return {
            nrUniq: nrUniq,
            totalMatches: nr,
            html: html,
            totalRules: Object.keys(regras).length,
            config: CONFIG
        };
    }

    global.UmPortugues = {
        config: CONFIG,
        grifa: grifa
    };
})(typeof window !== "undefined" ? window : globalThis);
