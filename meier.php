<?

require("lib.php");

$area = 'duvida';
$content_title = 'Dúvida: Méier ou Meier?';
$title = "$content_title - UmPortugues.com";

require("header.php");

// ..........................................................................

echo "<h2>$content_title</h2>\n\n";
echo $retweet."\n";
?>

<p>O Acordo Ortográfico retirou o acento agudo das paroxítonas com ditongos abertos ÉI, então <b>Meier</b> não leva acento.</p>

<dl class="citacao">
	<dt><a href="/acordo/base-ix#p3">Base IX, parágrafo 3º</a></dt>
	<dd><b>Não se acentuam</b> graficamente <b>os ditongos</b> representados por ei e <b>oi</b> da sílaba tónica/tônica das palavras <b>paroxítonas</b>, dado que existe oscilação em muitos casos entre o fechamento e a abertura na sua articulação.</dd>
</dl>

<p>Porém, paroxítonas terminadas em R são acentuadas, então <b>Méier</b> leva acento.</p>

<dl class="citacao">
	<dt><a href="/acordo/base-ix#p2">Base IX, parágrafo 2.º</a></dt>
	<dd><b>Recebem</b>, no entanto, <b>acento agudo:</b><br> 
a) As palavras <b>paroxítonas</b> que apresentam na <b>sílaba tónica/tônica</b> as vogais abertas grafadas a, 
e, <b>o</b> e ainda i ou u e que <b>terminam em</b> -l, -n, <b>-r</b>, -x e -ps</dd>
</dl>

<p>E agora, qual das regras seguir?</p>

<hr>

<h2>Grafia Oficial</h2>

<p><?=$volp?></p>

Ele traz uma recomendação específica para esta dúvida, não coberta pelo Acordo original:

<dl class="citacao">
	<dt><a href="http://www.academia.org.br/abl/media/Encarte_VOLP_5_Edicao_web.pdf">VOLP - Encarte de Correções e Aditamentos à 5ª Edição</a></dt>
	<dd>Página LII: 1) Restabelecer o acento gráfico nos paroxítonos com os ditongos éi e ói quando incluídos na regra geral dos terminados em -r: Méier, destróier.</dd>
</dl>

<hr>

<h2>Conclusão</h2>

<p>O correto é <strong>Méier</strong>, segundo o VOLP.</p>

<?
require("footer.php");
?>
