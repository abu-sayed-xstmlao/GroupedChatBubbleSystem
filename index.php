<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<meta http-equiv="X-UA-Compatible" content="ie=edge">

<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Poppins:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&display=swap" rel="stylesheet">
<style>
	body {
		font-family: Poppins;
	}
	.sms {
		display: flex;
		padding: 1px 7px;
	}

	.sms p {
		padding: 10px 15px;
		margin: 0;
		max-width: 70%;
		white-space: pre-line;
		transition: 3s ease;
	}

	.sms.incoming p {
		background: #f3f3f3;
		color: black;
		margin-right: auto;

	}
	.sms.outgoing p {
		background: #00a;
		color: white;
		margin-left: auto;
	}

	.sms.outgoing.single_bubble p {
		border-radius: 16px;
		margin-top: 10px;
		margin-bottom: 10px;
	}


	.sms.outgoing.start_bubble p {
		border-radius: 16px 16px 4px 16px;
		margin-top: 10px;
	}
	.sms.outgoing.middle_bubble p {
		border-radius: 16px 4px 4px 16px;
	}
	.sms.outgoing.end_bubble p {
		border-radius: 16px 4px 16px 16px;
		margin-bottom: 10px;
	}



	.sms.incoming.single_bubble p {
		border-radius: 16px;
		margin-top: 10px;
		margin-bottom: 10px;
	}
	.sms.incoming.start_bubble p {
		border-radius: 16px 16px 16px 4px;
		margin-top: 10px;
	}
	.sms.incoming.middle_bubble p {
		border-radius: 4px 16px 16px 4px;
	}
	.sms.incoming.end_bubble p {
		border-radius: 4px 16px 16px 16px;
		margin-bottom: 10px;
	}







</style>



<?php

function bn_to_hn($text) {
	$xar = array(
		"ँ", "ं", "ः", "ऄ",
		"अ", "आ", "इ", "ई",
		"उ", "ऊ", "ऋ", "ऌ",
		"ऍ", "ऎ", "ए", "ऐ",
		"ऑ", "ऒ", "ओ", "औ",
		"क", "ख", "ग", "घ",
		"ङ", "च", "छ", "ज",
		"झ", "ञ", "ट", "ठ",
		"ड", "ढ", "ण", "त",
		"थ", "द", "ध", "न",
		"ऩ", "प", "फ", "ब",
		"भ", "म", "य", "र",
		"ऱ", "ल", "ळ", "ऴ",
		"व", "श", "ष", "स",
		"ह", "ऺ", "ऻ", "़",
		"ऽ", "ा", "ि", "ी",
		"ु", "ू", "ृ", "ॄ",
		"ॅ", "ॆ", "े", "ै",
		"ॉ", "ॊ", "ो", "ौ",
		"्", "ॎ", "ॏ", "ॐ",
		"॑", "॒", "॓", "॔",
		"ॕ", "ॖ", "ॗ", "क़",
		"ख़", "ग़", "ज़", "ड़",
		"ढ़", "फ़", "य़", "ॠ",
		"ॡ", "ॢ", "ॣ", "।",
		"॥", "०", "१", "२",
		"३", "४", "५", "६",
		"७", "८", "९"
	);


	$yar = array (
		"ঁ", "ং", "ঃ", "঄",
		"অ", "আ", "ই", "ঈ",
		"উ", "ঊ", "ঋ", "ঌ",
		"঍", "঎", "এ", "ঐ",
		"঑", "঒", "ও", "ঔ",
		"ক", "খ", "গ", "ঘ",
		"ঙ", "চ", "ছ", "জ",
		"ঝ", "ঞ", "ট", "ঠ",
		"ড", "ঢ", "ণ", "ত",
		"থ", "দ", "ধ", "ন",
		"঩", "প", "ফ", "ব",
		"ভ", "ম", "য", "র",
		"঱", "ল", "঳", "঴",
		"঵", "শ", "ষ", "স",
		"হ", "঺", "঻", "়",
		"ঽ", "া", "ি", "ী",
		"ু", "ূ", "ৃ", "ৄ",
		"৅", "৆", "ে", "ৈ",
		"৉", "৊", "ো", "ৌ",
		"্", "ৎ", "৏", "৐",
		"৑", "৒", "৓", "৔",
		"৕", "৖", "ৗ", "৘",
		"৙", "৚", "৛", "ড়",
		"ঢ়", "৞", "য়", "ৠ",
		"ৡ", "ৢ", "ৣ", "৤",
		"৥", "০", "১", "২",
		"৩", "৪", "৫", "৬",
		"৭", "৮", "৯"

	);


	$oxar = array (
		"ଁ", "ଂ", "ଃ", "଄",
		"ଅ", "ଆ", "ଇ", "ଈ",
		"ଉ", "ଊ", "ଋ", "ଌ",
		"଍", "଎", "ଏ", "ଐ",
		"଑", "଒", "ଓ", "ଔ",
		"କ", "ଖ", "ଗ", "ଘ",
		"ଙ", "ଚ", "ଛ", "ଜ",
		"ଝ", "ଞ", "ଟ", "ଠ",
		"ଡ", "ଢ", "ଣ", "ତ",
		"ଥ", "ଦ", "ଧ", "ନ",
		"଩", "ପ", "ଫ", "ବ",
		"ଭ", "ମ", "ଯ", "ର",
		"଱", "ଲ", "ଳ", "଴",
		"ଵ", "ଶ", "ଷ", "ସ",
		"ହ", "଺", "଻", "଼",
		"ଽ", "ା", "ି", "ୀ",
		"ୁ", "ୂ", "ୃ", "ୄ",
		"୅", "୆", "େ", "ୈ",
		"୉", "୊", "ୋ", "ୌ",
		"୍", "୎", "୏", "୐",
		"୑", "୒", "୓", "୔",
		"୕", "ୖ", "ୗ", "୘",
		"୙", "୚", "୛", "ଡ଼",
		"ଢ଼", "୞", "ୟ", "ୠ",
		"ୡ", "ୢ", "ୣ", "୤",
		"୥", "୦", "୧", "୨",
		"୩", "୪", "୫", "୬",
		"୭", "୮", "୯"

	);

	return str_replace($yar, $xar, $text);

}



try {
	$db = new PDO("sqlite:messenger.db");
	$db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

}

catch (PDOException $e) {
	echo "Connection failed: " . $e->getMessage();
}




$query = $db->query("SELECT * FROM messages where address like '%22624864%'  order by unix + 0 asc limit 1287, 1006");

while ($row = $query->fetch(PDO::FETCH_ASSOC)) {

	if ($row["type"] == "1") {
		$type = "incoming";
	} else {
		$type = "outgoing";
	}

	echo "<div type=$type class=\"sms ".$type." \">";
	echo "<p>". bn_to_hn($row['content'])."</p>";
	echo "</div>";
}
?>

<script>
	function assignDefinedClasses(f = false) {
		let messages = document.querySelectorAll(".sms");

		for (let i = 0; i < messages.length; i++) {
			if (i == 0 && messages.length > 1) {
				let current_type = messages[i].getAttribute("type");
				let next_type = messages[i + 1].getAttribute("type");
				let div_class = "";
				if (current_type == next_type) {
					div_class = "start_bubble";
				} else {
					div_class = "single_bubble";
				}
				messages[i].classList.add(div_class);
			} else if (i == 0 && messages.length == 1) {
				let div_class = "single_bubble";
				messages[i].classList.add(div_class);
			} else if (i > 0 && i != messages.length -1) {
				let previous_type = messages[i - 1].getAttribute("type");
				let current_type = messages[i].getAttribute("type");
				let next_type = messages[i + 1].getAttribute("type");
				let div_class = "";
				if (previous_type != current_type && current_type != next_type) {
					div_class = "single_bubble";
				} else if (previous_type == current_type && current_type == next_type) {
					div_class = "middle_bubble";
				} else if (previous_type == current_type && current_type != next_type) {
					div_class = "end_bubble";
				} else if (previous_type != current_type && current_type == next_type) {
					div_class = "start_bubble";
				}
				messages[i].classList.add(div_class);
			} else if (i == messages.length -1 && messages.length > 1) {
				let previous_type = messages[i - 1].getAttribute("type");
				let current_type = messages[i].getAttribute("type");
				let div_class = "";
				if (current_type == previous_type) {
					div_class = "end_bubble";
				} else {
					div_class = "single_bubble";
				}
				messages[i].classList.add(div_class);
			}
		}
	}

	assignDefinedClasses();
</script>