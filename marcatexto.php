<?php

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
TODO: ads na página de resultados, com goole mandando ads relativas ao texto corrigido!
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

// Deu algum problema com o setlocale() + PCRE no servidor
// Aparentemente ele seta o locale corretamente (retornando a string pt_BR.UTF-8),
// mas o PCRE parece não enxergar a variável, pois p \w fica sem casar os acentos.
// O jeito foi voltar pro $w...
//
// setlocale(LC_ALL, 'pt_BR.UTF-8');
// define("CORE_LC", 'pt');
// define("CORE_LC2", 'BR');
// // define("TEXTDIRECTION","rtl");
// define("CHARSET", "utf-8"); // for a true multi-language site.

$area = 'marcatexto';

$texto_debug = "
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
";

// (=36) Com hífen sem-*: semamigo semágua sembloco semcasa semdedo semeclipse semégua semfala semgalo semhumano semiate semíris semjaula semkoala semlama semmacaco semnariz semovni semóculos sempasta semquasar semréptil semsapo semtatu semurubu semúnico semvicunha semwally semxaxim semyaya semzero !! sem-amigo sem-água sem-bloco sem-casa sem-dedo sem-eclipse sem-égua sem-fala sem-galo sem-humano sem-iate sem-íris sem-jaula sem-koala sem-lama sem-macaco sem-nariz sem-ovni sem-óculos sem-pasta sem-quasar sem-réptil sem-sapo sem-tatu sem-urubu sem-único sem-vicunha sem-wally sem-xaxim sem-yaya sem-zero
// (=36) Com hífen ex-*: examigo exágua exbloco excasa exdedo execlipse exégua exfala exgalo exhumano exiate exíris exjaula exkoala exlama exmacaco exnariz exovni exóculos expasta exquasar exréptil exsapo extatu exurubu exúnico exvicunha exwally exxaxim exyaya exzero !! ex-amigo ex-água ex-bloco ex-casa ex-dedo ex-eclipse ex-égua ex-fala ex-galo ex-humano ex-iate ex-íris ex-jaula ex-koala ex-lama ex-macaco ex-nariz ex-ovni ex-óculos ex-pasta ex-quasar ex-réptil ex-sapo ex-tatu ex-urubu ex-único ex-vicunha ex-wally ex-xaxim ex-yaya ex-zero / exaltar exílio externo

if ($debug_text) { $texto = $texto_debug; }

//////////////////////////////////////////////////////////////////////////////

function array_filter_regex($arr, $regex) {
	$ret = array();
	foreach ($arr as $key => $value) {
		if (preg_match('/'.$regex.'/', $value)) {
			$ret[] = $value;
		}
	}
	return $ret;
}

function unaccent($text) {
  static $search, $replace;
  if (!$search) {
    $search = $replace = array();
    // Get the HTML entities table into an array
    $trans = get_html_translation_table(HTML_ENTITIES);
    // Go through the entity mappings one-by-one
    foreach ($trans as $literal => $entity) {
      // Make sure we don't process any other characters such as fractions, quotes etc:
      if (ord($literal) >= 192) {
        // Get the accented form of the letter
        $search[] = utf8_encode($literal);
        // Get e.g. 'E' from the string '&Eacute'
        $replace[] = $entity[1];
      }
    }
  }
  return str_replace($search, $replace, $text);
}

function mysort($a, $b) {
	$a = strtolower(unaccent($a[2]));
	$b = strtolower(unaccent($b[2]));

	// strcmp($a, $b) -- isso resolve ao invés do if?
	if ($a == $b) {
		return 0;
	}
	return ($a < $b) ? -1 : 1;
}

function references($error_nr='')
{
	global $acordo;
	
	$ref_html = array();
	if (array_key_exists($error_nr, $acordo)) {

		// Compõe a lista de referências (no acordo) para esta palavra
		$refs = explode(' ', $acordo[$error_nr]);
			foreach ($refs as $key => $ref) {

				preg_match('/base-([ivx]+)(#p)?(\d+)?([a-z])?/u', $ref, $m);
				$ref_base = $m[1];
				$ref_para = $m[3];
				$ref_item = $m[4];

				$ref_link = "/acordo/$ref";
				$ref_text = 'Base '.strtoupper($ref_base);
				if ($ref_para) $ref_text.= " §$ref_para";
				if ($ref_item) $ref_text.= " $ref_item";
			
				$ref_html[] = "<a href=\"$ref_link\">$ref_text</a>";
			}
	}
	return $ref_html;
}

//////////////////////////////////////////////////////////////////////////////

// Ao adicionar prefixo terminado em consoante: ver regra =33
// Ao adicionar prefixo terminado em U: ver regras =28, =27

//Prefixos que SEMPRE levam hífen:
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
$prefixos = preg_split('/\s+/', trim("
ab
acro
ad
aero
agro
alvi
alti
anfi
ante
anti
aqua
aque
arce
arque
arqueo
arqui
audio
auto
bi
bio
buco
carbo
carboni
cardio
centro
cloro
contra
cripto
cromo
cromato
crono
cruci
deca
di
eco
eletro
endo
entre
ergo
etno
exo
extra
fisio
fito
fono
foto
gastro
geno
geo
hemi
hepta
hetero
hexa
hidro
hiper
hipno
hipo
homo
infra
inter
intra
iso
justa
lacto
lati
lipo
longi
macro
maxilo
maxi
mecano
mega
meia
melo
meno
meso
meta
metro
micro
mini
mono
morfo
multi
nano
não
necro
neo
neuro
ob
octo
odonto
oftalmo
oligo
orto
osmo
osteo
oto
oxi
oxido
paleo
panto
paqui
penta
petro
picto
pluri
pneumo
poli
proto
pseudo
psico
radio
retro
rodo
semi
sino
sismo
sob
sobre
sub
super
supra
tecno
tele
termo
tetra
trans
tri
turbo
ultra
uni
xilo
zoo
"));

//////////////////////////////////////////////////////////////////////////////

$regex_prefixos = '(' . implode('|', $prefixos) . ')';
$regex_prefixos_fim_a = '(' . implode('|', array_filter_regex($prefixos, 'a$')) .')';
$regex_prefixos_fim_e = '(' . implode('|', array_filter_regex($prefixos, 'e$')) .')';
$regex_prefixos_fim_i = '(' . implode('|', array_filter_regex($prefixos, 'i$')) .')';
$regex_prefixos_fim_o = '(' . implode('|', array_filter_regex($prefixos, 'o$')) .')';
// $regex_prefixos_fim_u = '(' . implode('|', array_filter_regex($prefixos, 'u$')) .')';

# prefixos que terminam em consoantes
$regex_prefixos_fim_b = '(' . implode('|', array_filter_regex($prefixos, 'b$')) .')';
$regex_prefixos_fim_d = '(' . implode('|', array_filter_regex($prefixos, 'd$')) .')';
// $regex_prefixos_fim_l = '(' . implode('|', array_filter_regex($prefixos, 'l$')) .')';
// $regex_prefixos_fim_m = '(' . implode('|', array_filter_regex($prefixos, 'm$')) .')';
// $regex_prefixos_fim_n = '(' . implode('|', array_filter_regex($prefixos, 'n$')) .')';
$regex_prefixos_fim_r = '(' . implode('|', array_filter_regex($prefixos, 'r$')) .')';
$regex_prefixos_fim_s = '(' . implode('|', array_filter_regex($prefixos, 's$')) .')';
// $regex_prefixos_fim_x = '(' . implode('|', array_filter_regex($prefixos, 'x$')) .')';

$regex_prefixos_fim_consoante = '(' . implode('|', array_filter_regex($prefixos, '[b-df-hj-np-tv-z]$')) .')';
$regex_prefixos_fim_vogal = '(' . implode('|', array_filter_regex($prefixos, '[aeiouáéíóúâêôãõûü]$')) .')';

// Sanity
if ($regex_prefixos               == '()') die("Erro: Prefixos vazios");
if ($regex_prefixos_fim_consoante == '()') die("Erro: Prefixos fim consoante vazio");
if ($regex_prefixos_fim_vogal     == '()') die("Erro: Prefixos fim vogal vazio");
// $regex_prefixos_fim_X (removed: lux)
foreach (str_split('aeiobdlmnrs') as $c) {
	$name = "\$regex_prefixos_fim_".$c;
	eval("\$value = $name;");
	if ($value == '()') die("Erro: Regex vazia $name");
	// print "$name = $value<br>";
}

//////////////////////////////////////////////////////////////////////////////

$regras = array();
$acordo = array();
$exemplos = array();
$excecoes = array();

function grifa($t)
{
	global $debug;
	global $debug_text;
	
	global $regras;
	global $acordo;
	global $exemplos;
	global $excecoes;
	global $my_domain;
	
	global $regex_prefixos;
	global $regex_prefixos_fim_a;
	global $regex_prefixos_fim_e;
	global $regex_prefixos_fim_i;
	global $regex_prefixos_fim_o;
	// global $regex_prefixos_fim_u;
	
	global $regex_prefixos_fim_b;
	global $regex_prefixos_fim_d;
	// global $regex_prefixos_fim_l;
	// global $regex_prefixos_fim_m;
	// global $regex_prefixos_fim_n;
	global $regex_prefixos_fim_r;
	global $regex_prefixos_fim_s;
	// global $regex_prefixos_fim_x;
	global $regex_prefixos_fim_consoante;
	global $regex_prefixos_fim_vogal;
	
	// setlocale(LC_ALL, 'pt_BR.UTF-8');
	// setlocale(LC_ALL, 'UTF-8');
	
	$t = htmlspecialchars($t);
	// $t = htmlspecialchars($t, ENT_QUOTES, "UTF-8");
	// $t = str_replace("\t", '&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;', $t); // Devo me preocupar com os TABs?

	$re = '';
	$err = '<span class="err">\0</span>';
	$fac = '<span class="fac">\0</span>';
	// $err12_ = '\1<span class="err">\2</span>';
	// $err1_2 = '<span class="err">\1</span>\2';
	
	// $w = '[\wáéíóúàâêôûãõüç]';
	// $W = '[^\wáéíóúàâêôûãõüç]';
	$w = '[a-záéíóúàâêôûãõüç]';

	// Remoção de prefixos especiais para certas regras
	// $regex_prefixos_sem_mal = str_replace('|mal|','|',$regex_prefixos);
	// $regex_prefixos_fim_consoante_sem_mal = str_replace('|mal|','|',$regex_prefixos_fim_consoante);
	$regex_prefixos_fim_b_sem_sub = str_replace('|sub','',$regex_prefixos_fim_b);	
	$regex_prefixos_fim_r_sem_inter = str_replace('inter|','',$regex_prefixos_fim_r);	
	// Sanity
	if ($regex_prefixos_fim_b_sem_sub == $regex_prefixos_fim_b) {
		die('Erro: Prefixo SUB- não foi excluído do final B');
	}
	if ($regex_prefixos_fim_r_sem_inter == $regex_prefixos_fim_r) {
		die('Erro: Prefixo INTER- não foi excluído do final R');
	}
		
////////////////////////////////////////////////////////////////////////////////////////////////////

	// @r1: Alfabeto passa a ter 26 letras, com K, Y e W.
	// -

////////////////////////////////////////////////////////////////////////////////////////////////////

	$i=18; // plural feminino
	$regras[$i] = "O trema foi extinto.";
	$exemplos[$i] = 'aguentar cinquenta frequente linguiça pinguim tranquilo';
	$excecoes[$i] = 'Nomes próprios estrangeiros e seus derivados: Müeller, mülleriano';
	$acordo[$i] = "base-i#p3 base-xiv"; # trema
	// Desc: Eliminação do trema em todos os casos que o Formulário de 1943 determinava.
	// Regra do trema: gue, gui, que, qui que tenham o u pronunciado. (pode ter acentos: lingüística)
	// Obs.: Usando uma regex mais exata pra não marcar nomes estrangeiros como Müeller.
	$t = preg_replace("/$w*[gq]ü[eéêií]$w*/ui", "@$i$err", $t);
	
////////////////////////////////////////////////////////////////////////////////////////////////////

	$i=19; // plural !feminino
	$regras[$i] = "Elimina-se o acento circunflexo das palavras terminadas em ÔO.";
	$exemplos[$i] = 'abençoo enjoo voo zoo';
	$acordo[$i] = "base-ix#p1 base-ix#p8"; # paroxitonas
	$t = preg_replace("/$w+[ô]os?\b/ui", "@$i$err", $t); // XXX precisa do [ô] pra separar do +, senão não casa...

	$i=20; // !plural !feminino
	$regras[$i] = "Elimina-se o acento circunflexo das palavras terminadas em ÊEM.";
	$exemplos[$i] = 'creem deem leem veem';
	$acordo[$i] = "base-ix#p7"; # paroxitonas
	$t = preg_replace("/$w+[ê]em\b/ui", "@$i$err", $t);  // XXX precisa do [ê] pra separar do +, senão não casa...

////////////////////////////////////////////////////////////////////////////////////////////////////

	$i=21; // plural feminino
	$regras[$i] = "Elimina-se o acento agudo das paroxítonas com ditongos abertos ÉI e ÓI.";
	$exemplos[$i] = 'assembleia asteroide boia heroico ideia geleia paranoico';
	$excecoes[$i] = 'Méier, destróier (<a href="/destroier">saiba mais</a>)';
	// $excecoes[$i] = 'destróier (<a href="/destroier">há controvérsia</a>), destróieres (proparoxítona), herói (oxítona)';
	$acordo[$i] = "base-ix#p3"; # paroxitonas
	// Exceção: palavras terminadas em “éis”, “éu(s)” e “ói(s)”: papéis, céu, troféus, dói, heróis.
	$t = preg_replace("/$w+éi(?!(s|er)\b)$w+/ui", "@$i$err", $t);  // !*éis !Méier
	$t = preg_replace("/$w+ói(?!(s|er(es)?)\b)$w+/ui", "@$i$err", $t);  // !*óis !destróier !destróieres
	// o \w+ no final garante que a palavra não termina em ói (dói), forçando paroxítonas
	// o (?!...) exclui as exceções de plural
	

////////////////////////////////////////////////////////////////////////////////////////////////////
 
	$i=22; // plural feminino
	$regras[$i] = "Elimina-se o acento agudo dos I e U tônicos depois de ditongos, nas paroxítonas.";
	$exemplos[$i] = 'baiúca/baiuca feiúra/feiura Sauípe/Sauipe';
	$acordo[$i] = "base-x#p4"; # tonica
	// XXX talvez remover esse teste, tá muito fraco...
	// Desc: Nas paroxítonas, desaparece o acento agudo dos I e U tônicos depois de ditongos
	// Ex. Í, Ú: baiúca boiúna feiúra Sauípe cauíla
	// consoante + vogal + i|u + i|ú + letra + letra
	$t = preg_replace("/$w*[b-df-hj-np-tv-z][aeiou][iu][íú][b-df-hj-np-tv-z][aeiou]s?\b/ui", "@$i$err", $t);
	// $t = preg_replace("/$w+[iu][íú](ca|n[ao]|ra|la|nh[ao]|pe)s?\b/ui", "@$i$err", $t);
	// Será que nessa não era melhor adicionar na mão as possibilidades? Parece muito genérica
	// Seria legal um regex pra identificar paroxítonas, com todas as terminações possíveis (última sílada)

////////////////////////////////////////////////////////////////////////////////////////////////////

	$i=23; // plural !feminino
	$regras[$i] = "Elimina-se o acento agudo do U tônico de verbos terminados em GUAR, QUAR e QUIR."; # como enxaguar, obliquar e delinquir.
	$exemplos[$i] = 'enxagúe/enxague_(tu) averigúe/averigue_(tu)';
	$acordo[$i] = "base-x#p7"; # tonica
	// Ex: flexão de aguar, averiguar, apaziguar, desaguar, enxaguar, obliquar e delinqüir
	// Desc: O “u” tônico de argüir e redargüir deixará de ser acentuado nas formas (tu) arguis/ redarguis, (ele) argui/ redargui, (eles) arguem/ redarguem.
	$t = preg_replace("/$w+[gq]ú(is|i|e|em)\b/ui", "@$i$err", $t);
	// Obs.: Essa regra é enorme no acordo, mas focando apenas nas mudanças do acento tônico, é só isso mesmo.

////////////////////////////////////////////////////////////////////////////////////////////////////

	$i=38; // plural !feminino
	$regras[$i] = "Não se usa hífen: em expressões que perderam a noção de composição.";
	$exemplos[$i] = 'girassol madressilva mandachuva pontapé paraquedas paraquedista';
	$acordo[$i] = "base-xv#p1";
	// INFO: deixar essa regra ANTES de: pára (=24)
	$t = preg_replace('/\bgira-(sol|sóis)\b/ui', "@$i$err", $t);
	$t = preg_replace('/\bmadre-silvas?\b/ui', "@$i$err", $t);
	$t = preg_replace('/\bmanda-chuvas?\b/ui', "@$i$err", $t);
	$t = preg_replace('/\bponta-pés?/ui', "@$i$err", $t); // Não usar \b por causa do é
	$t = preg_replace("/\bpara-qued$w+/ui", "@$i$err", $t); // o pára-* é pego em =24
	
////////////////////////////////////////////////////////////////////////////////////////////////////

	$i=24; // plural feminino
	$regras[$i] = "Elimina-se o acento diferencial em algumas palavras paroxítonas homógrafas.";
	$exemplos[$i] = 'pára/para pêlo/pelo pólo/polo pêra/pera';
	$excecoes[$i] = 'pôde, fôrma (facultativo), dêmos (facultativo)';
	$acordo[$i] = "base-ix#p9 base-ix#p6";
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
	$t = preg_replace('/\bpára\b/ui'	, "@$i$err", $t);
	$t = preg_replace('/\bp[éê]las?\b/ui'	, "@$i$err", $t);
	$t = preg_replace('/\bp[éêóô]los?\b/ui'	, "@$i$err", $t);
	$t = preg_replace('/\bpêr[ao]s?\b/ui'	, "@$i$err", $t);
	// acento facultativo
	// $t = preg_replace('/\bfôrmas?\b/ui'	, $fac, $t);
	// $t = preg_replace('/\bdêmos\b/ui'	, $fac, $t);
	
	// PÔR:
	// http://www.flip.pt/AcordoOrtográfico/TextodoAcordo/BaseVIIIDaacentuaçãográficadasoxítonas/tabid/522/Default.aspx
	// Base VIII - Observações
	// O ponto 3º desta base estipula a distinção, por meio de acentuação gráfica, entre pôr (verbo)  e por (preposição), o que constituiu uma excepção em relação ao ponto em que está inserido, mas também relativamente ao que é definido no ponto 9º da base IX, que prevê a queda "[...] quer do acento agudo, quer do circunflexo, para distinguir palavras paroxítonas que, tendo respetivamente vogal tónica/tônica aberta ou fechada, são homógrafas de palavras proclíticas. Assim, deixam de se distinguir pelo acento gráfico: para (á), flexão de parar, e para, preposição; pela(s) (é), substantivo e flexão de pelar, e pela(s), combinação de per e la(s); pelo (é), flexão de pelar, e pelo(s) (ê), substantivo ou combinação de per e lo(s); polo(s) (ó), substantivo, e polo(s), combinação antiga e popular de por e lo(s); etc.". Esta excepção contraria também o que é argumentado no ponto 5.4.1 da Nota Explicativa, uma vez que as razões invocadas para eliminar os acentos nos outros casos poderiam aplicar-se com a mesma propriedade neste caso: " a) Em primeiro lugar, por coerência com a abolição do acento gráfico já consagrada pelo Acordo de 1945, em Portugal, e pela Lei n.º 5765, de 18 de Dezembro de 1971, no Brasil, em casos semelhantes, como, por exemplo: acerto (ê), substantivo, e acerto (é), flexão de acertar; acordo (ô), substantivo, e acordo (ó), flexão de acordar; cor (ô), substantivo, e cor (ó), elemento da locução de cor; sede (ê) e sede (é), ambos substantivos; etc.; b) Em segundo lugar, porque, tratando-se de pares cujos elementos pertencem a classes gramaticais diferentes, o contexto sintáctico permite distinguir claramente tais homógrafas."

////////////////////////////////////////////////////////////////////////////////////////////////////

	$i=25; // plural feminino
	$regras[$i] = "Usa-se hífen: quando o segundo elemento começa com H.";
	$exemplos[$i] = 'pré-história super-homem';
	$excecoes[$i] = 'Quando o segundo elemento perdeu o H inicial: desumano, desumidificar, inábil';
	$acordo[$i] = "base-xvi#p1a";
	// $t = preg_replace('/\b'.$regex_prefixos_sem_mal."h$w+/ui", "@$i$err", $t); // Exceção: malha, malho, ...
	$t = preg_replace('/\b'.$regex_prefixos."h$w+/ui", "@$i$err", $t); // Exceção: malha, malho (MAL- já está fora de $regex_prefixos)

////////////////////////////////////////////////////////////////////////////////////////////////////

	$i=26; // plural femninino
	$regras[$i] = "Não se usa hífen: após os prefixos DES, IN e RE quando a palavra seguinte perdeu o H inicial.";
	$exemplos[$i] = 'desumano desumidificar inábil inumano reidratação reabilitar';
	$acordo[$i] = "base-xvi#p1a";
	$t = preg_replace("/\bdes-?h$w+/ui", "@$i$err", $t); // desH, des-H
	$t = preg_replace("/\bre-?h$w+/ui", "@$i$err", $t); // reH, re-H
	$t = preg_replace("/\bin-h$w+/ui", "@$i$err", $t); // in-H
	$t = preg_replace("/\bin(?!haca|hambu|hame|huma\b|haúma)h$w+/ui", "@$i$err", $t);
	// Exceção: inhaca inhambu inhame inhuma inhaúma

////////////////////////////////////////////////////////////////////////////////////////////////////

	$i=27; // plural femninino
	$regras[$i] = "Usa-se hífen: se o prefixo termina com a mesma vogal que inicia a palavra seguinte.";
	$exemplos[$i] = 'auto-observação contra-almirante micro-ondas micro-organismo semi-interno';
	$excecoes[$i] = 'Prefixo CO-: coordenar, cooperar, cooperação, cooptar, coocupante. ';
	$excecoes[$i].= 'Prefixo RE-: reeleger, reenviar, reescrever (<a href="/prefixo-re">saiba mais</a>)';
	$acordo[$i] = "base-xvi#p1b";
	//XXX restringir busca aos prefixos não perigosos, ou não precisa?
	// Nota: Lembre-se das vogais acentuadas
	// Ex.: anti-ibérico, auto-observação, contra-almirante, infra-axilar, micro-onda, micro-organismo, semi-interno, supra-auricular
	$t = preg_replace('/\b'.$regex_prefixos_fim_a."[aáâ]$w+/ui", "@$i$err", $t); // contra-água
	$t = preg_replace('/\b'.$regex_prefixos_fim_e."[eéê]$w+/ui", "@$i$err", $t); // entre-égua
	$t = preg_replace('/\b'.$regex_prefixos_fim_i."[ií]$w+/ui", "@$i$err", $t); // multi-íris
	$t = preg_replace('/\b'.$regex_prefixos_fim_o."[oóô]$w+/ui", "@$i$err", $t); // micro-ônibus
	// Não há nenhum prefixo terminado em U
	
////////////////////////////////////////////////////////////////////////////////////////////////////

	$i=29; // plural femninino
	$regras[$i] = "Não se usa hífen: se o prefixo termina em vogal e a palavra seguinte inicia por consoante diferente de H, R ou S.";
	$exemplos[$i] = 'autopeça coprodução geopolítica microcomputador seminovo';
	$excecoes[$i] = 'Prefixos que sempre levam hífen: pré-, pró-, sota-, soto-, vice-, vizo-';
	$acordo[$i] = "base-xvi";
	// Ex.: anteprojeto, antipedagógico, autopeça, autoproteção, coprodução, geopolítica, microcomputador, pseudomédico, semicírculo, semideus, seminovo, ultramoderno.
	$t = preg_replace('/\b'.$regex_prefixos_fim_vogal."-[bcdfgjklmnpqtvwxyz]$w+/ui", "@$i$err", $t);	
		
////////////////////////////////////////////////////////////////////////////////////////////////////

	$i=30; // plural feminino
	$regras[$i] = "Não se usa hífen: se o prefixo termina em vogal e a palavra seguinte inicia por R ou S. Além disso, o R e o S são dobrados.";
	$exemplos[$i] = 'antirrugas antissocial contrarregra minissaia ultrassom';
	$excecoes[$i] = 'Prefixos que sempre levam hífen: pré-, pró-, sota-, soto-, vice-, vizo-';
	$acordo[$i] = "base-xvi#p2a";
	// Ex.: antirrábico, antirracismo, antirreligioso, antirrugas, antissocial, biorritmo, contrarregra, contrassenso, cosseno, infrassom, georreferência, microssistema, minissaia, microrregião, multissecular, neorrealismo, neossimbolista, semirreta, ultrarresistente, ultrassom.
	$t = preg_replace('/\b'.$regex_prefixos_fim_vogal."-[rs]$w+/ui", "@$i$err", $t);

	// Pega erros do usuário: tirou o hífen mas não dobrou o RR/SS, exemplo: antirugas minisaia
	// Ver análise em: RR e SS nao dobrados.txt
	// TODO: georeferência (tem RR ou não - termo não cadastrado na ABL)
	// Prefixos 100% OK:
	$p = "extra hepta hexa infra intra justa meia supra ultra alvi anti arqui carboni cruci longi mini multi pluri uni arqueo audio buco cardio tecno";
	// Prefixos com exceções de uma sílaba (decare, arcere, telese) (vide $w+ na regex)
	$p.= " deca arce tele alti agro centro turbo";
	// Prefixos com poucas exceções
	$p.= " mega tetra sobre hemi maxi semi micro";
	$regex_temp = '(' . str_replace(' ', '|', $p) .')';
	$t = preg_replace('/\b'.$regex_temp."[rs][aáâeéêiíoóôuú]$w+/ui", "@$i$err", $t);
	$t = preg_replace('/\b'.$regex_temp."[rs][aáâeéêiíoóôuú]$w+/ui", "@$i$err", $t);
	$t = preg_replace("/\b(contra|ante|neo)s[aáâeéêiíoóôuú]$w+/ui", "@$i$err", $t); # PREFIXOs*
	$t = preg_replace("/\bcontrar[aáâeéêoóôuú]$w+/ui", "@$i$err", $t); # !contrari*
	$t = preg_replace("/\banter[áâeéêoóôuú]$w+/ui", "@$i$err", $t); # !anteral !anteri*
	$t = preg_replace("/\bautoret$w+/ui", "@$i$err", $t); # pega: autoretrato
	$t = preg_replace("/\bneor(?!ama|ina)[aáâeéêiíoóôuú]$w+/ui", "@$i$err", $t); # !neorama !neorina
	$t = preg_replace("/\bbio(?!rana|rexist|s[oó]fi)[rs][aáâeéêiíoóôuú]$w+/ui", "@$i$err", $t); # !biorana !biorexist* !biose !biosofia !biosófico
	$t = preg_replace("/\bcosenos?/ui", "@$i$err", $t); # !coseno

////////////////////////////////////////////////////////////////////////////////////////////////////

	$i=28; // plural femninino
	$regras[$i] = "Não se usa hífen: se o prefixo termina em vogal e a palavra seguinte inicia por vogal diferente.";
	$exemplos[$i] = 'antiaéreo autoajuda autoescola infraestrutura';	
	$excecoes[$i] = 'Prefixos que sempre levam hífen: pré-, pró-, sota-, soto-, vice-, vizo-';
	$acordo[$i] = "base-xvi#p2b";
	// Nota: Isso uniformiza várias exceções antes existentes.
	// Nota: Lembre-se das vogais acentuadas
	$t = preg_replace('/\b'.$regex_prefixos_fim_a."-[eéêiíoóôuú]$w+/ui", "@$i$err", $t);
	$t = preg_replace('/\b'.$regex_prefixos_fim_e."-[aáâiíoóôuú]$w+/ui", "@$i$err", $t);
	$t = preg_replace('/\b'.$regex_prefixos_fim_i."-[aáâeéêoóôuú]$w+/ui", "@$i$err", $t);
	$t = preg_replace('/\b'.$regex_prefixos_fim_o."-[aáâeéêiíuú]$w+/ui", "@$i$err", $t);
	// Não há nenhum prefixo terminado em U

////////////////////////////////////////////////////////////////////////////////////////////////////

	$i=31; // plural femninino
	$regras[$i] = "Não se usa hífen: se o prefixo termina em consoante e a palavra seguinte inicia por vogal.";
 	$exemplos[$i] = 'hiperativo interestadual superinteressante';
	$excecoes[$i] = 'Prefixos BEM-, MAL- e aqueles que sempre levam hífen: além-, aquém-, ex-, pós-, recém-, sem-';
	$acordo[$i] = "base-xvi#p1d";
	// Nota: Lembre-se das vogais acentuadas
	//Ex.: hiperacidez, hiperativo, interescolar, interestadual, interestelar, interestudantil, superamigo, superaquecimento, supereconômico, superexigente, superinteressante, superotimismo.
	// Exceção: mal-A usa hífen (=40) mas MAL- já está fora de $regex_prefixos*
	// $t = preg_replace('/\b'.$regex_prefixos_fim_consoante_sem_mal."-[aáâeéêiíoóôuú]$w+/ui", "@$i$err", $t);	
	$t = preg_replace('/\b'.$regex_prefixos_fim_consoante."-[aáâeéêiíoóôuú]$w+/ui", "@$i$err", $t);	

////////////////////////////////////////////////////////////////////////////////////////////////////

	$i=32; // plural femninino
	$regras[$i] = "Usa-se hífen: se o prefixo termina com a mesma consoante que inicia a palavra seguinte.";
	$exemplos[$i] = "hiper-reacionário inter-racial super-resistente";
	$acordo[$i] = "base-xvi#p1d";
	// Desc: Se o primeiro elemento termina por consoante igual à que inicia o segundo, usa-se o hífen.
	// Regra resumida (um pedaço): Há hífen em palavras formadas pelos prefixos hiper, inter e super quando combinados com elementos iniciados por r. 
	// Ex.: hiper-requintado, inter-racial, inter-regional, mal-limpo, sub-bibliotecário, super-racista, super-reacionário, super-resistente, super-romântico.
	$t = preg_replace('/\b'.$regex_prefixos_fim_b."b$w+/ui", "@$i$err", $t); // ab- ob- sob- (=41) sub- (=34)
	$t = preg_replace('/\b'.$regex_prefixos_fim_d."d$w+/ui", "@$i$err", $t); // ad- (=41)
	// $t = preg_replace('/\b'.$regex_prefixos_fim_l."l$w+/ui", "@$i$err", $t); // só mal- já tem em =40
	// $t = preg_replace('/\b'.$regex_prefixos_fim_m."m$w+/ui", "@$i$err", $t); // circum- (=35)
	// $t = preg_replace('/\b'.$regex_prefixos_fim_n."n$w+/ui", "@$i$err", $t); // pan- (=35)
	$t = preg_replace('/\b'.$regex_prefixos_fim_s."s$w+/ui", "@$i$err", $t); // pós- (=36) e trans
	// Prefixos com final R: inter- precisa de cuidados adicionais para evitar falsos-positivos
	$t = preg_replace('/\b'.$regex_prefixos_fim_r_sem_inter."r$w+/ui", "@$i$err", $t); // hiper- super-
	$t = preg_replace("/\binter(?!regno|rog|romp|rupç|rupt)r$w+/ui", "@$i$err", $t); // inter-
	// Prefixos perigosos (de fora da listagem padrão) que aqui é seguro de checar
	$t = preg_replace("/\bsemm$w+/ui", "@$i$err", $t); // sem-
	$t = preg_replace("/\bexx$w+/ui", "@$i$err", $t); // ex-

////////////////////////////////////////////////////////////////////////////////////////////////////

	$i=33; // plural feminino
	$regras[$i] = "Não se usa hífen: se o prefixo termina em consoante diferente da que inicia a palavra seguinte.";
	$exemplos[$i] = "hipermercado intermunicipal superproteção subchefe";
	$excecoes[$i] = 'Segunda palavra iniciada por H e prefixos que sempre levam hífen: além-, aquém-, ex-, pós-, recém-, sem-';
	$acordo[$i] = "base-xvi";
	// Exceção: Lembre-se que o H sempre puxa o hífen (o H foi removido das listas seguintes)
	$t = preg_replace('/\b'.$regex_prefixos_fim_d."-[bcfgjklmnpqrstvwxyz]$w+/ui", "@$i$err", $t);
	// $t = preg_replace('/\b'.$regex_prefixos_fim_l."-[bcdfgjkmnpqrstvwxyz]$w+/ui", "@$i$err", $t); // mal- (=40)
	// $t = preg_replace('/\b'.$regex_prefixos_fim_m."-[bcdfgjklnpqrstvwxyz]$w+/ui", "@$i$err", $t); // bem- circum- (=35)
	// $t = preg_replace('/\b'.$regex_prefixos_fim_n."-[bcdfgjklmpqrstvwxyz]$w+/ui", "@$i$err", $t); // pan- (=35)
	$t = preg_replace('/\b'.$regex_prefixos_fim_r."-[bcdfgjklmnpqstvwxyz]$w+/ui", "@$i$err", $t); // hiper- inter- super- 
	$t = preg_replace('/\b'.$regex_prefixos_fim_s."-[bcdfgjklmnpqrtvwxyz]$w+/ui", "@$i$err", $t); // pós- (=36) e trans
	// B: Prefixo SUB- tem sua própria regra em =34
	$t = preg_replace('/\b'.$regex_prefixos_fim_b_sem_sub."-[cdfgjklmnpqrstvwxyz]$w+/ui", "@$i$err", $t); // ab- ob- sob- (=41)
	
	
////////////////////////////////////////////////////////////////////////////////////////////////////

	$i=34; // plural femninino
	$regras[$i] = "Usa-se hífen: no prefixo SUB- seguido de B, H ou R.";
	$exemplos[$i] = "sub-bloco sub-humano sub-região sub-reino";
	$acordo[$i] = "base-xvi#p1a base-xvi#p1d";
	// Desc: O prefixo “sub-” se liga com hífen a “b”, “h” e “r”
	// Ex.: sub-bloco, sub-humano, sub-hepático, sub-região, sub-reino.
	$t = preg_replace("/\bsub[bhr]$w+/ui", "@$i$err", $t); // sub-BHR
	$t = preg_replace("/\bsub-[cdfgjklmnpqstvwxyz]$w+/ui", "@$i$err", $t); // sub-!BHR
	
////////////////////////////////////////////////////////////////////////////////////////////////////

	$i=35; // plural femninino
	$regras[$i] = "Usa-se hífen: nos prefixos CIRCUM- e PAN- seguidos de vogal, H, M ou N.";
	$exemplos[$i] = "circum-escolar circum-navegação pan-americano pan-negritude";
	$acordo[$i] = "base-xvi#p1c";
	// Desc: Os prefixos “circum-” e “pan-” se ligam com hífen a vogal, “h”, “m” e “n”
	// Nota: Lembre-se das vogais acentuadas
	//Ex.: circum-escolar, circum-navegação, pan-americano, pan-mágico, pan-negritude.
	$t = preg_replace("/\bcircum[aáâeéêiíoóôuúhmn]$w+/ui", "@$i$err", $t);
	$t = preg_replace("/\bpan(?!aceia|amá|amenh|amense|arício|ariz|ela|egíric|elinha|eton|if[íi]c|or[âa]m)[aáâeéêiíoóôuúhmn]$w+/ui", "@$i$err", $t);  // panAEIOUHMN // XXX regra perigosa, pode pegar várias palavras comuns
	$t = preg_replace("/\b(circum|pan)-[^aáâeéêiíoóôuúhmn]$w+/ui", "@$i$err", $t);  // pan/circum-!AEIOUHMN

////////////////////////////////////////////////////////////////////////////////////////////////////

	$i=36; // plural femninino
	$regras[$i] = "Usa-se hífen: nos prefixos além-, aquém-, ex-, grã-, grão-, pré-, pró-, pós-, recém-, sem-, sota-, soto-, vice- e vizo-.";
	$exemplos[$i] = 'além-túmulo ex-mulher pré-escola pós-graduação recém-casado sem-teto vice-prefeito';
	$acordo[$i] = "base-xv#p2 base-xv#p5 base-xvi#p1e base-xvi#p1f";
	// Desc: Prefixos que sempre levam hífen: além, aquém, ex, grã, grão, pré, pró, pós, recém, sem, sota, soto, vice, vizo
	// Nota: não estou casando ex- e sem- (muito genéricos)
	$t = preg_replace("/\balém$w+/ui", "@$i$err", $t); // sem exceções
	$t = preg_replace("/\baquém$w+/ui", "@$i$err", $t); // sem exceções
	// $t = preg_replace("/\bex[^-$W]$w+/ui", "@$i$err", $t); // XXX muitas exceções, não rola
	$t = preg_replace("/\bgrã[a-np-záéíóúàâêôûãõüç]$w+/ui", "@$i$err", $t); // sem exceções / confunde com grão
	$t = preg_replace("/\bgrão$w+/ui", "@$i$err", $t); // sem exceções
	$t = preg_replace("/\bpré(?!dica|dio|lio|stimo|stito|vi[oa])$w+/ui", "@$i$err", $t); // Exceção: prédica prédio prélio préstimo préstito prévio prévia
	$t = preg_replace(  "/\bpró(?!cer|cere|clise|dig[oa]|dromo|fase|fug[oa]|gnato|logo|pole|polis|pri[oa]|sper[oa]|stata|tese|ton|vid[oa]|xim[oa])$w+/ui", "@$i$err", $t); // Exceção: prócer prócere próclise pródigo pródiga pródromo prófase prófugo prófuga prógnato prólogo própole própolis próprio própria próspero próspera próstata prótese próton próvido próvida próximo próxima
	$t = preg_replace( "/\bpós(?!tero|tumo)$w+/ui", "@$i$err", $t); // Exceção: póstero póstumo
	$t = preg_replace("/\brecém$w+/ui", "@$i$err", $t); // sem exceções
	// $t = preg_replace(  "/\bsem[^-$W]$w+/ui", "@$i$err", $t); // XXX muitas exceções, não rola
	$t = preg_replace("/\bsota(?!(que|vento)s?\b)$w+/ui", "@$i$err", $t); // Exceção: sotaque sotavento
	$t = preg_replace("/\bsoto(?!por\b)$w+/ui", "@$i$err", $t); // Exceção: sotopor
	$t = preg_replace("/\bvice(?!jar\b|jantes?\b)$w+/ui", "@$i$err", $t); // Exceção: vicejar, vicejante
	$t = preg_replace("/\bvizo$w+/ui", "@$i$err", $t); // sem exceções

////////////////////////////////////////////////////////////////////////////////////////////////////

	$i=37; // plural femninino
	$regras[$i] = "Usa-se hífen: no prefixo CO- somente quando seguido de H.";
	$exemplos[$i] = 'co-herdeiro coautor coeditor cooperativa';
	$acordo[$i] = "base-xvi#p2b base-xvi#p1a base-xvi#p1b";
	$t = preg_replace("/\bco-[a-gi-záéíóúàâêôûãõüç]$w+/ui", "@$i$err", $t); // co-^h
	$t = preg_replace("/\bcoh$w+/ui", "@$i$err", $t);
	
////////////////////////////////////////////////////////////////////////////////////////////////////

	$i=39; // plural femninino
	$regras[$i] = "Usa-se hífen: no prefixo BEM-, sempre.";
	$exemplos[$i] = "bem-amado bem-casado bem-estar bem-feito bem-humorado bem-me-quer bem-te-vi bem-vindo";
	$acordo[$i] = "base-xv#p4";
	// Desc: O prefixo bem- leva hífen sempre (ao contrário de mal, pois M só vem antes de P e B)
	$t = preg_replace("/\bbem(?!ol\b)$w+/ui", "@$i$err", $t); // Exceção: bemol

////////////////////////////////////////////////////////////////////////////////////////////////////

	$i=40; // plural femninino
	$regras[$i] = "Usa-se hífen: no prefixo MAL- quando seguido por vogal, H ou L.";
	$exemplos[$i] = "mal-amado mal-estar mal-humorado mal-lavado malcriado malfeito malmequer";
	$acordo[$i] = "base-xv#p4";
	// Desc: O prefixo mal- leva hífen quando seguido por vogal ou H e L (considerando que os termos formem uma unidade sintagmática e semântica)
	$t = preg_replace("/\bmal-[bcdfgjkmnpqrstvwxyz]$w+/ui", "@$i$err", $t); // separado de consoante (!HL) é erro
	$t = preg_replace("/\bmal(?!ha|ho)h$w+/ui", "@$i$err", $t); // grudado com H é erro (!malha* !malho*)
	$t = preg_replace("/\bmall$w+/ui", "@$i$err", $t); // grudado com L é erro (L-L)
	//TODO grudado com vogal (muitos falsos-positivos: mala, maloca, maligno, fica difícil)

////////////////////////////////////////////////////////////////////////////////////////////////////

	$i=41;
	$regras[$i] = "Os prefixos AB-, AD-, OB- e SOB- perderam o hífen obrigatório antes de R.";
	$acordo[$i] = "base-xvi";
	$t = preg_replace("/\b(ab|ad|ob|sob)-r$w+/ui", "@$i$err", $t);

	// Dicionário ABL, 2ª edição:
	// 9º Quando o 1º elemento termina por b- (ab-, ob- sob-, sub-), d- (ad-) e o segundo elemento começa por b e r:
	// ad-renal, ad-referendar, ab-rupto, sub-reitor, sub-bar, sub-réptil, sub-bélico, sub-bosque, sub-rogar, sob-rogar.

	// Obs.: adrenalina, adrenalite e afins já são exceções consagradas pelo uso. Ab-rupto é preferível a abrupto.
	
	// Por outro lado, o texto legal prevê o hífen nas formações em que o prefixo termina em r, quando combinado com elementos iniciados por r, mas não prevê os casos em que o primeiro elemento termina em consoante oclusiva (ex.: ab-, ad-, ob-, sob-, sub-) e o segundo elemento se inicia por r (ex.: ab-reacção, ad-reacção, ob-repção, sob-rojar, sub-reptício) |cf. Acordo de 1945, Base XXIX, 6.º e 7.º|. Para que seja mantida a pronúncia rr do segundo elemento, terá de manter-se o hífen. De outro modo, a consoante r ligar-se-á à consoante que a precede e passará de vibrante velar /R/ (ex.: sub-reptício /subR/), como na palavra carro, a vibrante alveolar /r/ (ex.: subreptício /subr/]), como na palavra caro.
	// http://www.flip.pt/AcordoOrtográfico/TextodoAcordo/BaseXVIDohífennasformações/tabid/530/Default.aspx - Base XVI - Observações

////////////////////////////////////////////////////////////////////////////////////////////////////

	$i=42;
	// plural
	$regras[$i] = "Não se usa hífen: nas locuções substantivas, adjetivas, pronominais, adverbiais, prepositivas e conjuncionais.";
	$exemplos[$i] = "calcanhar_de_aquiles cão_de_guarda ponto_e_vírgula";
	$excecoes[$i] = 'Palavras já consagradas pelo uso: água-de-colônia, arco-da-velha, côr-de-rosa, mais-que-perfeito, pé-de-meia, ao deus-dará, à queima-roupa';
	$acordo[$i] = "base-xv#p6";
	
	$locucoes = "
		a-fim-de
		a-fim-de-que
		a-olhos-vistos
		a-par-de
		abaixo-de
		acerca-de
		acima-de
		advogados?-do-diabo
		alma-danada
		ao-passo-que
		apesar-de
		aquando-de
		ar-comprimidos?
		ar-condicionados?
		arco-e-flechas?
		bicos?-de-papagaio
		bocas?-de-fogo
		bolas?-de-neve
		braços?-armados?
		brigas?-de-rua
		bumba-meu-boi
		burros?-de-carga
		cabeças?-de-vento
		cabeças?-duras?
		cada-um
		cafundó-de-judas
		cafés?-da-manhã
		cafés?-pretos?
		calcanhar(es)?-de-aquiles
		camisas?-de-vênus
		caso-a-caso
		chaves?-mestras?
		circuitos?-integrados?
		comum-de-dois
		contanto-que
		cor-de-açafrão
		cor-de-café-com-leite
		cor-de-vinho
		cão-de-guarda
		cães-de-guarda
		céu-da-boca
		danças?-do-ventre
		de-mais
		de-repente
		debaixo-de
		depois-de-amanhã
		deus-nos-acuda
		disse-me-disse
		ele-próprio
		em-cima
		enquanto-a
		face-a-face
		faz-de-contas
		fim-de-semana
		fins-de-semana
		finais-de-semana
		final-de-semana
		fogos?-de-santelmo
		folha-de-flandres
		frases?-feitas?
		genera(l|is)-de-divisão
		juiz(es)?-de-paz
		leva-e-traz
		logo-que
		mano-a-mano
		maria-vai-com-as-outras
		mãos?-de-ferro
		mãos?-de-obra
		não-me-toques
		nós-mesmos
		oficia(l|is)-de-dia
		olho-da-rua
		pau-a-piques?
		paus?-de-arara
		peitos?-do-pé
		ponto-a-ponto
		pontos?-de-exclamação
		pontos?-de-interrogação
		pontos?-de-venda
		ponto-e-vírgulas?
		pontos?-final
		por-baixo-de
		por-cima-de
		por-conseguinte
		por-isso
		pratos?-feitos?
		prisão-de-ventre
		pés?-de-chinelo
		pés?-de-moleque
		pés?-sujos?
		quanto-a
		quarto-crescentes?
		quarto-minguantes?
		quem-quer-que-seja
		ruas?-sem-saída
		salas?-de-jantar
		salve-se-quem-puder
		secretárias?-eletrônicas?
		sem-fim
		tomara-que-caia
		tuta-e-meia
		tão-somente
		visto-que
		à-parte
		à-parte-de
		à-toa
		à-vontade
		às-direitas
		águas?-de-rosas
"; # água-de-rosas não tá pegando por causa do \b+á
	$regex_locucoes = '(' . preg_replace('/\n\t*/ui', '|', trim($locucoes)) .')';
	$t = preg_replace("/\b$regex_locucoes/ui", "@$i$err", $t);
 
// // guarda* !guardar* guardachuva guardaroupa, tudo errado, deve ter hífen. Exceção verbo guardar e derivados (guardado, guardei, guardaria)
// // outros prefixos: ano-luz, arcebispo-bispo, arco-íris, decreto-lei, és-sueste, médico-cirurgião, rainha-cláudia, tenente-coronel, tio-avô, turma-piloto; alcaide-mor, amor-perfeito, guarda-noturno, mato-grossense, norte-americano, porto-alegrense, sul-africano; afro-asiático, afro-luso-brasileiro, azul-escuro, luso-brasileiro, primeiro-ministro, primeiro-sargento, primo-infeção, segunda-feira; conta-gotas, finca-pé, guarda-chuva.
// 
// //  Os compostos do tipo verbo + substantivo são geralmente hifenizados (ex.: corta-vento, guarda-roupa, lava-louça, tapa-olhos, etc.), como aliás se verifica no exemplário do ponto 1º. Em observação a este ponto, o texto do acordo prevê, no entanto, a queda do hífen em mandachuva e paraquedas, considerando que, nestes dois casos, se perdeu "a noção de composição”, contrariando assim a tradição lexicográfica (portuguesa e brasileira), que maioritariamente regista estes vocábulos hifenizados.


////////////////////////////////////////////////////////////////////////////////////////////////////

	// Ver =96, que é idêntico
	$i=91;
	$regras[$i] = "A palavra destróier é controversa, porém acentuada segundo o VOLP. <br>Leia os detalhes em <a href=\"/destroier\">$my_domain/destroier</a>";
	// $t = preg_replace("/\bdestr[óo]ier\b/ui", "@$i$err", $t);  // destróier destroier
	$t = preg_replace("/\bdestroier\b/ui", "@$i$err", $t);  // destroier
	
	$i=92;
	$regras[$i] = "Expressões de composição com o prefixo PARA- continuam hifenizadas, exceto paraquedas. <br>Leia os detalhes em <a href=\"/prefixo-para\">$my_domain/prefixo-para</a>";
	// Usando também o (incorreto) prefixo pára (com acento) pra pegar mais palavras
	// $t = preg_replace("/\bp[áa]ra-(?!qued)[bcdfgjklmnpqrstvwxyz]$w+\b/ui", "@$i$err", $t); // para-lama
	$t = preg_replace("/\bp[áa]ra(brisas?|choques?|chuvas?|fios|fogos?|lamas?|luz(es)?|muros?|r?raios?|s?s(ol|óis)|ventos?)\b/ui", "@$i$err", $t);
	// $t = preg_replace("/\bp[áa]rarr$w+\b/ui", "@$i$err", $t); // tem muita palavra com prefixo pararr no VOLP
	// $t = preg_replace("/\bp[áa]rass(?!imp)$w+\b/ui", "@$i$err", $t); // tem muita palavra com prefixo parass no VOLP

	$i=93;
	$regras[$i] = "Palavras com o prefixo RE- seguido de E não levam hífen, são exceção à regra. <br>Leia os detalhes em <a href=\"/prefixo-re\">$my_domain/prefixo-re</a>";
	$t = preg_replace("/\bre-e$w+\b/ui", "@$i$err", $t);
	
	$i=94;
	$regras[$i] = "As locuções dia-a-dia e corpo-a-corpo não são consideradas 'exceções já consagradas pelo uso', segundo o VOLP. <br>Leia os detalhes em <a href=\"/dia-a-dia\">$my_domain/dia-a-dia</a>";
	$t = preg_replace("/\b(dia-a-dias?|corpo-a-corpo)\b/ui", "@$i$err", $t);
	// http://www.kplus.com.br/materia.asp?co=238&rv=Gramatica

	// Sem hífen: gota-a-gota passo-a-passo lado-a-lado ponto-a-ponto face-a-face uma-a-uma boca-a-boca dia-a-dia corpo-a-corpo


	// $i=95; // xv#p6  exceção xv#p3
	// $regras[$i] = "O uso do hífen em locuções ainda aguarda uma definição oficial sobre sua grafia. <br>Leia os detalhes em <a href=\"/locucoes\">$my_domain/locucoes</a>";
	// $t = preg_replace("/\bre-?e$w+\b/ui", "@$i$err", $t);

	// água-de-colónia, arco-da-velha, cor-de-rosa, 
	// mais-que-perfeito, pé-de-meia, ao deus-dará, à queima-roupa)

	// Ver =91, que é idêntico
	$i=96;
	$regras[$i] = "A palavra Méier é controversa, porém acentuada segundo o VOLP. <br>Leia os detalhes em <a href=\"/meier\">$my_domain/meier</a>";
	$t = preg_replace("/\bMeier\b/u", "@$i$err", $t);  // Meier

	
////////////////////////////////////////////////////////////////////////////////////////////////////

	// minha formatação
	if ($debug_text) {
		// $t = preg_replace('/^.*?:/mu', '<b>\0</b>', $t); // negrito na minha saída
		$t = preg_replace('/^----$/mu', '<hr>', $t); // HR
		$t = preg_replace('/ !! (.*)/mu', '<br><span class="ok">\1</span>', $t); // negrito na minha saída
	}	
	
	// Extrai a lista de palavras erradas
	// preg_match_all('|<span class="err.*?">([^<].*?)</span>|u', $t, $results);
	preg_match_all('|@(\d\d)<span class="err">([^<@].*?)</span>|u', $t, $results, PREG_SET_ORDER);
	

	// Ordena alfabeticamente as palavras erradas
	// usort($erradas, "mysort");
	usort($results, "mysort");
	$nr = count($results);

	// echo "<pre>";
	// print_r($results);
	// echo "</pre>";
	
	// Guarda resultado num array novo
	$word_list = array();
	
	// extrai palavra/num, unique
	foreach ($results as $key => $value) {
		$error_nr = $value[1];
		// $acordo_refs = $acordo[$error_nr];
		$wrong_word = $value[2];
		// $word_list[] = "$wrong_word <a href=\"#\" onClick=\"show($error_nr)\">?</a>";
		// $word_list[] = "$wrong_word <a href=\"#\" title=\"${regras[$error_nr]} (Referências: $acordo_refs)\">?</a>";
		// $word_list[$error_nr] = "$wrong_word";
		$word_list[$wrong_word] = "$error_nr";
	}
	
	// Formata lista de palavras erradas
	$word_list_html = "";
	foreach ($word_list as $word => $error_nr) {
		
		$ref_html = references($error_nr);
		
		// Se tem alguma referência, adiciona parágrafo novo
		if (count($ref_html)) {
			$ref_html = "<p class=\"acordo-ref\">Referência oficial do Acordo Ortográfico: ".implode(', ', $ref_html)."</p>";
		} else {
			$ref_html = "";
		}
		
		// Exemplos
		$exemplos_html = "";
		if (array_key_exists($error_nr, $exemplos)) {
			$exemplos_text = str_replace('_', ' ', str_replace(' ', ', ', trim($exemplos[$error_nr])));
			$exemplos_html = "<p class=\"exemplos\">Exemplos: $exemplos_text.</p>";
		}

		// Exceções
		$excecoes_html = "";
		if (array_key_exists($error_nr, $excecoes)) {
			$excecoes_text = trim($excecoes[$error_nr]);
			$excecoes_html = "<p class=\"excecoes\">Exceções: $excecoes_text.</p>";
		}
		
		// Regra
		$rule_id = ($debug) ? " <span class=\"debug\">=$error_nr</span>" : "";
		$regra_html = '<p class="regra">'.$regras[$error_nr].$rule_id.'</p>';
		
		// Adiciona a palavra e sua descrição à lista de palavras
		$word_list_html .= "<dt>$word</dt><dd>$regra_html $exemplos_html $excecoes_html $ref_html</dd>";
	}
	
	$word_list_html = "<dl>$word_list_html</dl>";
	
	// XXX xunxo
	// Insere o texto do erro na classe
	for ($i=18;$i<45;$i++) {
	 	$t = preg_replace("|@$i(<span class=\"err\")>|u", "\\1 title=\"${regras[$i]}\">", $t);
	}
	for ($i=90;$i<99;$i++) { // specific words: >90
		$error_text = preg_replace('/\. .*/', '.', $regras[$i]); // Remove "Leia os detalhes em LINK"
	 	$t = preg_replace("|@$i(<span class=\"err\")>|u", "\\1 title=\"$error_text\">", $t);
	}

 	// $t = preg_replace('|@21(<span class="err")>|u', "\\1 title=\"${regras[21]}\">", $t);
 	$t = preg_replace('|@\d\d(<span class="err")>|u', "\\1>", $t); // remove caso ainda tenha sobrado algum
	
	// Conta ocorrências de palavras únicas
	$nr_uniq = count($word_list);
	
	if ($nr_uniq == 1) {
		$img = '<img src="quase.jpg" class="animal">';
		$word_list_headline = "<h2>Quase!<br>Encontrei só uma palavra incorreta:</h2>";
	} else {
		$img = '<img src="ops'.rand(1,2).'.jpg" class="animal">';
		// http://flickr.com/photos/lajardi/463885139/
		$word_list_headline = "<h2>Ops!<br>Encontrei $nr_uniq palavras incorretas:</h2>";
	}

	/// AdSense xunxado
	$adsense = True; // XXX
	if ($adsense) {
		$ads = file_get_contents("./ads-banner.html");
	} else {
		$ads = '<h1><u>/!\</u> ADSENSE DESLIGADO <u>/!\</u></h1>';
	}

	$word_list_html = "$img<div id=\"wordlist\">$word_list_headline $ads $word_list_html</div>";

	if ($debug_text) { $word_list_html = ""; } // Hides to unpollute output
	
	if ($nr == 0) {
		$ret = ""; // Returns nothing, let caller decide what to do

	} else {
		
		if ($nr == 1) {
			$header.= "<hr><h2>Marquei a palavra incorreta em seu texto:</h2>";
			// $header.= "<hr><h2>Marquei uma palavra em seu texto:</h2>";
		} else {
			$header.= "<hr><h2>Marquei as palavras incorretas em seu texto:</h2>";
			// $header.= "<hr><h2>Marquei $nr palavras em seu texto:</h2>";
		}
		
		// DIVão
		$t = nl2br($t); # preserve original line breaks from the user text
		$ret = "$word_list_html\n";
		$ret.= "<div id=\"grifado\">$header\n<div id=\"grifado-texto\">$t</div><p class=\"mini dica\">Dica: Aponte o mouse na palavra marcada para ver qual a regra ela quebrou.</p></div><hr>\n";
	}
		
	return array($nr_uniq, $ret);
}

/*
Thanks for this! It just saved me days worth of trial and error. For what it's worth, if you're importing Unicode text from Windows (via file upload) and you want to convert it to UTF-8 (Windows Unicode is actually UTF-16), use:

$string = mb_convert_encoding($string, 'UTF-8', 'UTF-16');

See http://us.php.net/manual/en/ref.mbstring.php#50298 for more info.

==========================

You should always use the html_encode() function above to encode plain text content as you output it to a web page.

==========================

Be aware that when using the "/u" modifier, if your input text contains any bad UTF-8 code sequences, then preg_replace will return an empty string, regardless of whether there were any matches.

This is due to the PCRE library returning an error code if the string contains bad UTF-8.
*/
?>
