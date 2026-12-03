<?

require("lib.php");
$area = 'testes';
$content_title = 'Resumo das novidades do Acordo Ortográfico';
$title = "$content_title - $title1";

require("header.php");


// ..........................................................................

require("marcatexto.php");
$lixo = grifa(''); # load $regras

// ..........................................................................

echo "<h2>$content_title</h2>\n\n";
echo "$retweet\n";
?>

<p>Aqui está a lista completa das <? echo count($regras); ?> regras que compõem a bateria de testes do verificador do site UmPortugues.com. Essa listagem também serve como um resumo das mudanças trazidas pelo Acordo Ortográfico.</p>

<?
echo "<ol id=\"testes\">";

ksort($regras); # Sort by test number (like =23)
foreach ($regras as $number => $text) {
	$rule_id = ($debug) ? " <span class=\"debug\">=$number</span>" : "";
	
	$ref_list = references($number);
	$refs = ($ref_list) ? "<br>".implode(', ', $ref_list) : "";
	
	echo "<li>$text$rule_id$refs</li>";
}

echo "</ol>";
?>

<p>Mais testes serão adicionados quando necessário. Você pode acompanhar pelo Twitter: <a href="<?=$twitter?>">@UmPortugues</a>.</p>
<p>Não há garantia de que o resultado seja 100% preciso, portanto revise seu texto.</p>
<p>Sugestões de melhorias são bem-vindas, mande para <?= $link_contato ?>.</p>

<!-- <p>Todos os testes são baseados no <a href="/acordo">texto oficial do Acordo Ortográfico</a>.</p> -->
<!-- Porém, podem haver discordâncias na interpretação de alguns tópicos do Acordo.
às divergências na interpretação do texto oficial
Pela natureza automática 
O autor deste site não se responsabiliza pelo uso destas informações  -->
	
<hr>

<h2>Evolução do verificador</h2>

<ul id="changelog">
<li><i>02/02/2009</i> Lançamento do site</li>
<li><i>03/02/2009</i> Arrumado "interrompido" ser marcado incorretamente (obrigado Fernando Bittencourt)</li>
<li><i>03/02/2009</i> Adicionado limite máximo para texto do usuário em 20KB (obrigado Arthur Bárbaro)</li>
<li><i>04/02/2009</i> "destróier" continua com acento, pois é paroxítona terminada em R</li>
<li><i>05/02/2009</i> "destróieres" continua com acento, pois é proparoxítona</li>
<li><i>05/02/2009</i> Agora mostra as exceções à regra, na lista de palavras incorretas</li>
<li><i>05/02/2009</i> Arrumado "interroguei" ser marcado incorretamente</li>
<li><i>05/02/2009</i> "ponta-pé" não leva mais hífen</li>
<li><i>05/02/2009</i> Arrumado "MAL-L" ser marcado incorretamente</li>
<li><i>05/02/2009</i> Arrumado "prefixo_terminado_em_vogal-H" ser marcado incorretamente</li>
<li><i>05/02/2009</i> Arrumado problema de hífen com segunda palavra iniciada em Ú ("super-único")</li>
<li><i>05/02/2009</i> Arrumado problema de CIRCUM-vogal e CIRCUM-N serem marcados incorretamente</li>
<li><i>05/02/2009</i> Arrumado problema de PAN-vogal e PAN-M serem marcados incorretamente</li>
<li><i>05/02/2009</i> Teste novo: os prefixos AB-, AD-, OB- e SOB- seguidos de R perderam o hífen</li>
<li><i>10/02/2009</i> Teste novo: destróier/destroier, com página explicativa</li>
<li><i>11/02/2009</i> Teste novo: para-lamas/paralamas, com página explicativa</li>
<li><i>11/02/2009</i> Teste novo: re-escrever/reescrever, com página explicativa (obrigado Daniel Teivelis)</li>
<!-- 11/02/2009: Adicionado link para o Twitter em /testes -->
<li><i>11/02/2009</i> Link novo "Termos duvidosos", para carregar as palavras de grafia indefinida</li>
<!-- 11/02/2009: Navegação entre tópicos no final das páginas explicativas dos termos duvidosos -->
<!-- 12/02/2009: Rodapé com mais informações de contato: e-mail, twitter, blog -->
<!-- 12/02/2009: Tópico novo "Evolução do verificador" no final da página com a bateria de testes -->
<li><i>18/02/2009</i> Adicionado prefixo DI- às verificações ("diibridismo") (obrigado Gérson Luiz Garcia)</li>
<li><i>18/02/2009</i> Teste novo: dia-a-dia e corpo-a-corpo, com página explicativa (obrigado Beatriz Cruz)</li>
<li><i>10/03/2009</i> Teste novo: prefixo sem hífen, porém sem RR e SS dobrados (obrigado Sérgio Gielow)</li>
<li><i>10/03/2009</i> Teste novo: não se usa hífen nas locuções substantivas, adjetivas, pronominais, adverbiais, prepositivas e conjuncionais (obrigado a todos)</li>
<!-- 09/07/2010: Nova lista de atalhos para trechos do texto oficial do Acordo -->
<!-- 09/07/2010: Adicionada explicação detalhada sobre o formato dos links para cada base, parágrafo e item do acordo -->
<li><i>09/07/2010</i> VOLP: sanada a dúvida destróier/destroier, site e testes atualizados</li>
<li><i>09/07/2010</i> VOLP: sanada a dúvida para-lamas/paralamas, site e testes atualizados</li>
<li><i>09/07/2010</i> VOLP: sanada a dúvida re-escrever/reescrever, site e testes atualizados</li>
<li><i>09/07/2010</i> VOLP: sanada a dúvida dia-a-dia e corpo-a-corpo, site e testes atualizados</li>
<li><i>09/07/2010</i> Teste novo: Méier/Meier, com página explicativa</li>
<!-- 09/07/2010: "Termos duvidosos" agora conta com a versão correta e incorreta de cada palavra</li> -->
<!-- 09/07/2010: Botão retweet adicionado nas páginas de dúvidas e índice do acordo</li> -->
<!-- 09/07/2010: Acordo: Texto oficial do Acordo Ortográfico de 1990 no topo de cada base linka pro índice -->
<!-- 09/07/2010: Testes: <title> igual ao H2 da página (e não o genérico do site) -->
<!-- 09/07/2010: Testes: Título trocado de "lista de testes" pra "resumo das novidades" -->
<!-- 09/07/2010: Acordo: Tópicos novo Destaques -->
<!-- 09/07/2010: Mapa do site no rodapé de todas as páginas -->
<li><i>09/07/2010</i> Reforçado o aviso sobre erros da regra antiga, que não são detectados (obrigado Fernanda Stefano)</li>
<!-- 05/10/2010: Adicionado favicon e meta-description (obrigado André Dias) -->
<!-- 05/10/2010: =30 adicionado teste para "autoretrato" -->
<li><i>05/10/2010</i> Melhorado teste #5 (I e U tônicos), que marcava "genuíno" incorretamente (obrigado Giseli Ramos)</li>
<li><i>04/12/2026</i> Removidos todos os anúncios do site</li>


<li><a href="<?=$twitter?>">Acompanhe ao vivo</a></li>
</ul>


<?
require("footer.php");
?>
