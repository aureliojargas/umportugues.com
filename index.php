<?

/*
	links nas bandeiras e nos países (Fabio Lima)
	http://www.editoranacional.com.br/images/pdf/ajustes1edicao.pdf
	
lançamento:
	guarda-chuva, conta-gotas e assemelhados (cadastrar cada palavra)
	contato (texto explicativo?) curitibano, 31 anos, etc
	primeiro capítulo do acordo (!base)
	download PDF ? hospedar no site
	AURELIO nome clash == cool (só anúncio?)
	bd: datahora + IP + len(texto), pra começar (google?)
depois:	
	bloquear GET, e POST remoto (como?)
	Google Search no texto do acordo
	reorganizar códigos dos testes =23 (=10 acentos =50 =60 =70 hífen)
	fazer tamanho do textarea mais flexível (aumentar qdo texto é grande)
	bd cadastrando textos usados
	ajude a melhorar! form
	http://br.php.net/str_word_count
	mais caixas na principal
	UmPortugues/prefixos /falsos-prefixos /radicais /sufixos /diferencas (artigo wikipedia)
	UmPT.com
outros:
	http://ramonpage.com/ortografa/
	http://www.interney.net/conversor-ortografico.php (http://www.interney.net/?p=9764462)
	http://www.flip.pt/FLiPOnline/ConversorparaoAcordoOrtográfico/tabid/566/Default.aspx
links:
	http://educacao.ig.com.br/acordo_ortografico/
	http://www.portaldalinguaportuguesa.org/?action=acordo
	http://www.portaldalinguaportuguesa.org/index.php?action=acordo&version=1990
	http://prowebpt.com/2008/05/02/tudo-sobre-o-novo-acordo-ortografico/
	http://www.academia.org.br
	http://pt.wikipedia.org/wiki/Acordo_ortográfico_de_1990
	http://en.wikipedia.org/wiki/Brazilian_Portuguese
	http://images.ig.com.br/hotsites/reforma_ortografica/Guia_Reforma_Ortografica_CP.pdf
	http://pt.wikipedia.org/wiki/Ortografia_da_língua_portuguesa
	http://pt.wikipedia.org/wiki/Anexo:Lista_das_alterações_previstas_pelo_acordo_ortográfico_de_1990	
	http://emdefesadalinguaportuguesa.blogspot.com/
	http://www1.folha.uol.com.br/folha/especial/2008/reformaortografica/mudancas.shtml
	http://www.atica.com.br/novaortografia/index_.htm
	http://www.dicas-l.com.br/dicas-l/20090220.php
	http://www.abril.com.br/reforma-ortografica/integra.shtml
	
	Muito bom, novidades do texto oficial em amarelo
	Assim eu posso saber quais são as novidades
	http://www.flip.pt/AcordoOrtográfico/TextodoAcordo/BaseIDoalfabetoedosnomespróprios/tabid/512/Default.aspx
	
	Artigo legal falando sobre as lacunas do acordo:
	http://www1.folha.uol.com.br/folha/educacao/ult305u460778.shtml
	
	Não existe mais hífen
	- Em locuções de qualquer tipo (substantivas, adjetivas, pronominais, verbais, adverbiais, prepositivas ou conjuncionais): cão de guarda, fim de semana, café com leite, pão de mel, sala de jantar, cartão de visita, cor de vinho, à vontade, abaixo de, acerca de etc.
	- Exceções: água-de-colônia, arco-da-velha, cor-de-rosa, mais-que-perfeito, pé-de-meia, ao-deus-dará, à queima-roupa.
*/

	require("lib.php");
	$area = 'index';

	// Avoid remote execution
	// HTTP_REFERER: Not all user agents will set this, and some provide the ability to modify HTTP_REFERER as a feature. In short, it cannot really be trusted. (usar cookies ou 'HTTP_HOST' ?)
	// if ($_SERVER['REQUEST_METHOD'] == 'POST') {
	//	$referer = isset($_SERVER['HTTP_REFERER']) ? $_SERVER['HTTP_REFERER'] : '';
	// 	if (!preg_match('/http:\/\/(www.)?(umportugues.com|pt.localhost)/i', $referer)) {
	// 		die();
	// 	}
	// }
	
	// Sanity: Max size
	if (strlen($_POST['texto']) > $max_input) {
		die("Ops, texto muito extenso.");
	}
	
	// Get user text from textarea
	$texto = trim($_POST['texto']);

	// Undo the silly PHP escaping (if needed)
	// DEACTIVATED in 2023-04-25: This function was removed in PHP 8
	// if (get_magic_quotes_gpc()) {
	//	$texto = stripslashes($texto);
	// }
	
	if ($texto) {
		require("marcatexto.php");
		list($erradas, $marcado) = grifa($texto);
		
		if ($erradas == 0) {
			$input_title = 'Mais uma vez?';
			$instrucoes = '';
		} else {
			$input_title = 'Ei, vamos tentar de novo?';
			$instrucoes = 'Na caixa ao lado, corrija as palavras incorretas e tente novamente!';
		}
	} else {
		$input_title = 'Aprenda escrevendo:';
		$instrucoes = 'Quer saber se o seu texto está correto, segundo as novas regras do Acordo Ortográfico? Basta digitá-lo na caixa ao lado e apertar o botão Enviar. Experimente!';
		$instrucoes = 'Digite seu texto na caixa ao lado e aperte o botão Enviar. O verificador ortográfico do UmPortugues.com marcará as palavras que estiverem incorretas segundo a nova grafia. Experimente!';
		$instrucoes = 'Digite seu texto e aperte o botão Enviar. O verificador ortográfico UmPortugues marcará as palavras que estiverem incorretas segundo a nova grafia. Experimente!';
		$back = ''; // Main page, back is not needed
	}
	
	require("header.php");
?>

<!--..........................................................................-->

<?php if (!$texto): ?>

<div id="intro">

<?
	if ($adsense) {
		// require("ads-box-image.html"); 
		require("ads-box-336.html"); 
	} else {
		echo '<h1><u>/!\</u> ADSENSE DESLIGADO <u>/!\</u></h1>';
	}
?>

<h2>Bem-vindo(a)!</h2>

<p>Desde 1º de janeiro de 2009 entrou em vigor no Brasil a nova grafia do português, definida pelo Acordo Ortográfico de 1990. O trema foi extinto, algumas palavras perderam acentos e as regras do hífen mudaram.</p>

<p>Agora é preciso <strong>aprender</strong> a escrever do jeito novo. O site UmPortugues.com foi criado para ajudar nesta tarefa, trazendo textos e ferramentas que auxiliam no aprendizado da grafia. Vamos estudar?</p>
</div>

<hr>

<!--..........................................................................-->

<?php endif ?>

<?php if ($texto): ?>

<div id="output">
	<?php if ($erradas == 0): ?>

		<img src="ok<?=rand(1,3)?>.jpg" class="animal" style="margin-top:20px">

		<table border="0" style="margin:20px 0 10px 0;height:128px">
		<tr>
			<td><img src="ok.gif" alt=""></td>
			<td><h2 style="margin:0">Parabéns! Seu texto está correto.</h2></td>
		</tr>
		</table>

		<p>Seu texto está 100% correto segundo a <a href="/testes">bateria de testes</a> das novas regras do <a href="/acordo">Acordo Ortográfico</a>.</p>

		<p>Mas lembre-se que ainda podem existir erros de ortografia e gramática da regra antiga, que não são detectados por este verificador, portanto revise seu texto.</p>

		<?
			if ($adsense) {
				require("ads-twins.html"); 
			} else {
				echo '<h1><u>/!\</u> ADSENSE DESLIGADO <u>/!\</u></h1>';
			}
		?>

		<hr>

	<?php else: ?>
		<?= $marcado ?>
	<?php endif ?>

</div> <!-- output -->

<?php endif ?>

<!--..........................................................................-->

<div id="input">
	<h2><?= $input_title ?></h2>

	<form name="inputbox" action="" method="POST">
		<table cellspacing="0" border="0">
		<tr>
			<td rowspan="2" style="width:428px; padding-right:20px">
				<div> <!-- IE needs a DIV around TEXTAREA to respect the rules -->
				<textarea id="texto" name="texto"
			 		rows="<?print ($texto) ? "15" : "10";?>"><?=$texto?></textarea>
				</div>
			</td>
			<td class="instrucoes mini" valign="top">
				<?= $instrucoes ?>
			</td>
		</tr>
		<tr>
			<td valign="bottom">
				<input type="submit" value="Enviar" style="margin-top:20px" onclick="return checkSize()">
			</td>
		</tr>
		<tr>
			<td style="text-align:right;padding-right:20px;font-size:75%">
				<?php if (!$texto): ?>	
				<a href="javascript:carregaExemplo(1)">Texto de exemplo</a> |
				<a href="javascript:carregaExemplo(2)">Termos duvidosos</a>
				<?php endif ?>
			</td>
		</tr>
		</table>
	</form>

	<p class="attention mini"><b>Aviso Importante:</b> Este é um verificador ortográfico especializado nas mudanças introduzidas pelo Acordo Ortográfico. Ele não detecta erros de ortografia e gramática da regra antiga (pré-acordo). Revise seu texto antes de submetê-lo.</p>

</div> <!-- input -->

<!--..........................................................................-->

<?php if (!$texto): ?>
<hr>

<?
	if ($adsense) {
		require("ads-box-336-image.html"); 
	} else {
		echo '<h1><u>/!\</u> ADSENSE DESLIGADO <u>/!\</u></h1>';
	}
?>

<h2>Aprenda lendo:</h2>

<p>Aqui você pode ler com calma o <a href="/acordo">texto oficial do Acordo Ortográfico</a>. Saiba todos os detalhes de cada regra, as exceções e os exemplos de uso.</p>

<p>Este é o texto original de 1990, assinado pelos oito países participantes. Ele é a "bíblia" que definiu todos os pontos do acordo. Estude-o com muita atenção, para dominar a nova grafia do português.</p>

<!--..........................................................................-->

<div id="mais">
	<hr>
<h2>Saiba mais:</h2>

<table id="boxes" cellspacing="20"> <!-- IE 5.5 doesn't respect border-spacing -->
<tr>
	<td>
	<h3>Destaques do Acordo</h3>
	<ul>
	<li><a href="/acordo/alfabeto">Letras K, W e Y</a></li>
	<li><a href="/acordo/trema">O trema morreu</a></li>
	<li><a href="/acordo/paroxitonas#p7">"Creem" sem acento</a></li>
	<li><a href="/acordo/paroxitonas#p8">"Voo" sem acento</a></li>
	<li><a href="/acordo/paroxitonas#p3">"Ideia" e "joia" sem acento</a></li>
	<li><a href="/acordo/prefixo#p2b">"Autoescola" sem hífen</a></li>
	<li><a href="/acordo/prefixo#p1b">"Micro-ondas" com hífen</a></li>
	<li><a href="/acordo/composto#p1">"Paraquedas" sem hífen</a></li>
	<li><a href="/acordo/prefixo#p2a">"Antirrugas" sem hífen e RR</a></li>
	</ul>
	</td>

	<td>
	<h3>Países participantes</h3>
	<ul>
	<li>Angola</li>
	<li>Brasil</li>
	<li>Cabo Verde</li>
	<li>Guiné-Bissau</li>
	<li>Moçambique</li>
	<li>Portugal</li>
	<li>São Tomé e Príncipe</li>
	<li>Timor Leste</li>
	</ul>
	</td>

	<td>
	<h3>Datas importantes</h3>
	<ul>
	<li><!-- 16 -->dez-1990: Criação do Acordo</li>
	<li><!-- 23 -->ago-1991: Portugal ratificou</li>
	<li><!-- 01 -->jan-1994: Implantação prevista (não aconteceu)</li>
	<li><!-- 18 -->abr-1995: Brasil ratificou</li>
	<!-- <li>17-jul-1998: 1º Protocolo Modificativo</li> -->
	<!-- <li>??-jul-2004: 2º Protocolo Modificativo</li> -->
	<li><!-- 01 -->jan-2009: Implantação no Brasil (transição)</li>
	<li><!-- 01 -->jan-2013: Obrigatório no Brasil (adiado)</li>
	<li><!-- 01 -->jan-2016: Obrigatório no Brasil</li>
	</ul>
	</td>
</tr>
</table>

</div> <!-- aprenda -->


<?php else: ?>

	<?php if ($erradas > 0): ?>

	<hr>

	<h2>Dúvidas?</h2>

	<p>Seu texto foi submetido a uma <a href="/testes">bateria de testes</a> composta por <? echo count($regras); ?> verificações relativas às novas regras do <a href="/acordo">Acordo Ortográfico</a>.</p>

	<p>Infelizmente o seu texto não foi aprovado, pois algumas palavras estão em desacordo com as novas regras do português. Corrija o texto na caixa acima e aperte novamente o botão Enviar.</p>

	<!-- <p>Sugestões de melhorias para este verificador são bem-vindas, mande para <?= $link_contato ?>.</p> -->
	<!-- <p>Se você considera que alguma palavra foi marcada incorretamente, isso pode representar uma falha no programa. Por favor, avise-me no e-mail <?=$link_contato?>.</p> -->

	<hr>

	<h2>Por que o site não corrige o texto automaticamente?</h2>

	<p>Seria rápido e fácil, não? Você cola o texto aqui e o site o corrige automaticamente.</p>

	<p>Mas isso não é bom, porque <strong>assim você não aprende</strong>.</p>

	<p>E você precisa aprender. As novas regras logo entrarão em vigor e você terá que segui-las. É inevitável. Ou você quer escrever errado e ficar dependente de um site para sempre?</p>

	<p>Por isso esta ferramenta marca as palavras incorretas e lhe ensina o que está errado, para que você então corrija cada uma e vá aprendendo aos poucos. Assim, cada vez que você usar este site, errará menos, até chegar o dia que ele não será mais necessário.</p>

	<p>E este é meu objetivo: <strong>que você aprenda de verdade e não precise mais voltar aqui</strong> :)</p>

	<?php endif ?>
<?php endif ?>

<?
	require("footer.php");
?>
