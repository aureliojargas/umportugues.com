<?
//	acordo/index.php
	
	require("../lib.php");

	$area = 'acordo';

	$nav_arr = array( # for prev/next
		'i'	=> ':ii',
		'ii'	=> 'i:iii',
		'iii'	=> 'ii:iv',
		'iv'	=> 'iii:v',
		'v'	=> 'iv:vi',
		'vi'	=> 'v:vii',
		'vii'	=> 'vi:viii',
		'viii'	=> 'vii:ix',
		'ix'	=> 'viii:x',
		'x'	=> 'ix:xi',
		'xi'	=> 'x:xii',
		'xii'	=> 'xi:xiii',
		'xiii'	=> 'xii:xiv',
		'xiv'	=> 'xiii:xv',
		'xv'	=> 'xiv:xvi',
		'xvi'	=> 'xv:xvii',
		'xvii'	=> 'xvi:xviii',
		'xviii'	=> 'xvii:xix',
		'xix'	=> 'xviii:xx',
		'xx'	=> 'xix:xxi',
		'xxi'	=> 'xx:',
		);
	
	// Get base
	$base = $_GET['base'];
	
	// Set <TITLE>
	if ($base) {
		$base_nr = str_replace('base-', '', $base);
		$title = "Base ".strtoupper($base_nr)." - $title2";
	}

	// Header
	require("../header.php");
	
	// Contents
	if ($base) {

		echo '<a class="plain" href="/acordo"><h2 class="strip">Texto oficial do Acordo Ortográfico de 1990</h2></a>';
		echo "\n\n";
		
		if (file_exists("$base.html")) {
			
			// Google AdSense
			// if ($adsense) {
			// 	echo '<center>';
			// 	require("../ads-banner.html"); 
			// 	echo '</center>';
			// } else {
			// 	echo '<h1><u>/!\</u> ADSENSE DESLIGADO <u>/!\</u></h1>';
			// }
			
			// Contents
			include("$base.html");
			
			// Navigation: prev/next
			echo "<hr>";
			list($prev, $next) = explode(':', $nav_arr[$base_nr]);

			if ($base_nr == 'xxi') echo "<a href=\".\" class=\"next\">Índice »</a>";
			if ($next)    echo "<a href=\"base-$next\" class=\"next\">Base ".strtoupper($next)." »</a>";
			if ($prev)    echo "<a href=\"base-$prev\" class=\"prev\">« Base ".strtoupper($prev)."</a>";
			if ($base_nr == 'i'  ) echo "<a href=\".\" class=\"prev\">« Índice</a>";
		}
		else {
			echo "<p class=\"error\">Tópico não encontrado: '$base'</p>";
		}
		echo "<hr>Veja mais:";
	} else {
		// index page
		echo "<h2>Texto oficial do Acordo Ortográfico de 1990</h2>\n\n";
		echo $retweet."\n\n";
	}

	// Nav
	include("nav.html");

	if (!$base) {
?>

<p>Este é o texto oficial do Acordo Ortográfico, aprovado pelos países integrantes em 1990. Cada tópico (chamado base) é independente, não é obrigatória a leitura sequencial do documento.</p>

<hr>

<h2 id="destaques">Destaques</h2>

<p>Aqui está o essencial do Acordo Ortográfico, para você aprender e fixar:</p>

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

<hr>

<h2 id="atalhos">Atalhos</h2>

<p>Aqui estão os atalhos para os tópicos do acordo, em ordem alfabética. Útil para encontrar rapidamente um tema específico.</p>

<table class="comparacao" width="330px">
	<tr><td><a href="/acordo/alfabeto">alfabeto</a></td><td><a href="/acordo/locucoes">locuções</a></td></tr>
	<tr><td><a href="/acordo/apostrofo">apóstrofo</a></td><td><a href="/acordo/maiusculas">maiúsculas</a></td></tr>
	<tr><td><a href="/acordo/assinaturas">assinaturas</a></td><td><a href="/acordo/minusculas">minúsculas</a></td></tr>
	<tr><td><a href="/acordo/atonas">átonas</a></td><td><a href="/acordo/nasais">nasais</a></td></tr>
	<tr><td><a href="/acordo/compostos">compostos</a></td><td><a href="/acordo/oxitonas">oxítonas</a></td></tr>
	<tr><td><a href="/acordo/derivadas">derivadas</a></td><td><a href="/acordo/paroxitonas">paroxítonas</a></td></tr>
	<tr><td><a href="/acordo/ditongos">ditongos</a></td><td><a href="/acordo/prefixos">prefixos</a></td></tr>
	<tr><td><a href="/acordo/divisao">divisão</a></td><td><a href="/acordo/proparoxitonas">proparoxítonas</a></td></tr>
	<tr><td><a href="/acordo/encadeamentos">encadeamentos</a></td><td><a href="/acordo/recomposicao">recomposição</a></td></tr>
	<tr><td><a href="/acordo/enclise">ênclise</a></td><td><a href="/acordo/sequencias">sequências</a></td></tr>
	<tr><td><a href="/acordo/firmas">firmas</a></td><td><a href="/acordo/silabas">sílabas</a></td></tr>
	<tr><td><a href="/acordo/grafemas">grafemas</a></td><td><a href="/acordo/sufixos">sufixos</a></td></tr>
	<tr><td><a href="/acordo/grave">grave</a></td><td><a href="/acordo/tmese">tmese</a></td></tr>
	<tr><td><a href="/acordo/h">h</a></td><td><a href="/acordo/tonicas">tônicas</a></td></tr>
	<tr><td><a href="/acordo/haver">haver</a></td><td><a href="/acordo/trema">trema</a></td></tr>
</table>

<p>Obs.: Note que o endereço (URL) de cada atalho é curto e fácil de lembrar, bom para compartilhar com os amigos.</p>

<hr>

<h2>Referências (links)</h2>

<p>Se você quer compartilhar com amigos ou alunos algum trecho específico do acordo, é fácil. Há um endereço especial para cada base, seus parágrafos e itens. Por exemplo, o endereço do parágrafo 5º da Base IX é:</p>

<blockquote>
	<a href="/acordo/base-ix#p5">http://<?= $_SERVER['SERVER_NAME'] ?>/acordo/base-ix#p5</a>
</blockquote>

<p>Cada base tem seu próprio endereço, curto e fácil de lembrar, no formato:
	
<blockquote>
	<p>/acordo/base-<strong>NÚMERO_ROMANO</strong></p>

	<p>Exemplos:<br>
	<a href="/acordo/base-i">http://<?= $_SERVER['SERVER_NAME'] ?>/acordo/base-i</a><br>
	<a href="/acordo/base-iii">http://<?= $_SERVER['SERVER_NAME'] ?>/acordo/base-iii</a><br>
	<a href="/acordo/base-ix">http://<?= $_SERVER['SERVER_NAME'] ?>/acordo/base-ix</a>
	</p>
</blockquote>

<p>Para indicar um parágrafo específico, basta adicionar no final do endereço:</p>

<blockquote>
	<p>#p<strong>NÚMERO_PARÁGRAFO</strong></p>

	<p>Exemplos:<br>
	<a href="/acordo/base-ix#p2">http://<?= $_SERVER['SERVER_NAME'] ?>/acordo/base-ix#p2</a><br>
	<a href="/acordo/base-ix#p4">http://<?= $_SERVER['SERVER_NAME'] ?>/acordo/base-ix#p4</a><br>
	<a href="/acordo/base-ix#p5">http://<?= $_SERVER['SERVER_NAME'] ?>/acordo/base-ix#p5</a>
	</p>

	<p><i>Dica: No texto do acordo, clique no título do parágrafo para saber seu endereço. O título está na cor laranja.</i></p>
</blockquote>

<p>Ainda é possível adicionar uma letra no final do endereço, para indicar um item específico dentro do parágrafo.</p>

<blockquote>
	<p>Exemplos:<br>
	<a href="/acordo/base-ix#p5a">http://<?= $_SERVER['SERVER_NAME'] ?>/acordo/base-ix#p5a</a><br>
	<a href="/acordo/base-ix#p5b">http://<?= $_SERVER['SERVER_NAME'] ?>/acordo/base-ix#p5b</a><br>
	<a href="/acordo/base-ix#p5c">http://<?= $_SERVER['SERVER_NAME'] ?>/acordo/base-ix#p5c</a>
	</p>

	<p><i>Dica: No texto do acordo, clique no título do item para saber seu endereço. O título está na cor laranja.</i></p>
</blockquote>

<!-- <hr> -->
	
<?		
	}

	// Footer
	require("../footer.php");
?>
