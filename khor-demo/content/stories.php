<?php
/**
 * Sample stories. Newest first; the first one becomes the cover.
 *
 * @package KhorDemo
 */

defined( 'ABSPATH' ) || exit;

return array(
	array(
		'slug' => 'crossing-the-creek', 'lang' => 'en', 'pair' => 'creek', 'topic' => 'places', 'image' => 'creek',
		'title' => 'The shortest boat trip in Dubai still crosses the whole city',
		'excerpt' => 'An abra takes a few minutes to go from Deira to Bur Dubai. Sit on the bench and you can see how the place grew.',
		'body' => array(
			'You step down, not up, to board an abra. The boat is low and open, with one long bench along the middle and a flat roof for shade. There is no ticket gate and no seat number. You sit where the last person left a space, facing the water.',
			'The creek is the reason the city is here. It is a saltwater inlet that runs in from the Gulf, and for a long time it was the only sheltered place on this stretch of coast to unload a boat. Deira grew on one bank and Bur Dubai on the other. The abra did the work of a bridge before there was one.',
			'## What to look at',
			'Leaving from the Bur Dubai side, look back first. The square towers above the roofs of Al Fahidi are wind towers, built to catch moving air and send it down into the rooms. Then look ahead, to the wharf at Deira, where wooden dhows tie up side by side and cargo waits on the quay.',
			'> Halfway across, both banks are the same distance away, and neither one looks like the main one.',
			'The crossing is a good lesson in scale. From a car, the creek is something you pass over or under. From the bench it is wide, busy and slightly rough, and the people beside you are mostly on their way to work.',
			'## When to go',
			'Late afternoon gives you the light and the most traffic on the water. Go across once with your phone out and come back with it in your pocket. The second trip is the one you will remember.',
		),
	),
	array(
		'slug' => 'wind-tower', 'lang' => 'en', 'pair' => 'tower', 'topic' => 'design', 'image' => 'tower',
		'title' => 'How a wind tower cools a room with no machine',
		'excerpt' => 'The barjeel has no moving parts. It works because hot air and moving air both behave predictably.',
		'body' => array(
			'A wind tower, or barjeel, looks like a chimney that has been opened on all four sides. That is close to how it works, except that it brings air in as well as letting it out.',
			'Inside, two walls cross from corner to corner and split the shaft into four channels. Whichever way the wind blows, one side of the tower faces it. The air hits the crossed wall, turns, and drops down the channel into the room below. On the sheltered side, the pressure is lower, so stale air is drawn up and out.',
			'## Why height matters',
			'Wind is slower near the ground, where buildings and people get in its way. A tower reaches the faster air above the roofs. It also catches less dust, because sand travels low.',
			'When there is no wind, the tower still does something. Hot air rises, so the shaft becomes a way out for the heat of the room.',
			'> The feeling of cool comes mostly from air moving over skin, not from a drop on a thermometer.',
			'That is why the seats were placed right under the opening. The design did not try to cool a whole house. It made one very good place to sit, and people came to it.',
		),
	),
	array(
		'slug' => 'two-alphabets-one-line', 'lang' => 'en', 'pair' => 'letters', 'topic' => 'design', 'image' => 'letters',
		'title' => 'Two alphabets on one line, and why one always looks smaller',
		'excerpt' => 'Set Arabic and English at the same size and they will not match. The numbers agree, but your eye does not.',
		'body' => array(
			'Put an English word next to an Arabic one, give both the same font size, and the Arabic usually looks smaller. Nothing is broken. Font size measures the box a letter sits in, not the letter.',
			'Latin letters spend most of that box on the space between the baseline and the top of a small x. Arabic has no small x. Its letters sit low, then reach far above and below the line, so the box has to leave room for both ends. What remains for the body of the word is smaller.',
			'## Three fixes that work',
			'Choose a family where one designer drew both scripts together. The weight of the strokes will already agree, which matters more than the height.',
			'Give Arabic more line height. Dots and marks above one line should not touch the tails of the line before it.',
			'Remove letter spacing from Arabic completely. The letters are joined, and pulling them apart breaks the word. A tight heading in English and a normal one in Arabic can sit side by side and look like the same voice.',
			'> Matching two scripts is not about making them equal. It is about making neither one look like the translation.',
			'Then check it the simple way. Step back until you cannot read either word. If one side looks darker or smaller, keep adjusting.',
		),
	),
	array(
		'slug' => 'kamal', 'lang' => 'en', 'pair' => '', 'topic' => 'technology', 'image' => 'kamal',
		'title' => 'The kamal: finding the way home with a card and a string',
		'excerpt' => 'Sailors in the Indian Ocean measured the stars with a small piece of wood. It is one of the clearest tools ever made.',
		'body' => array(
			'Take a small rectangle of wood. Make a hole in the middle, pass a string through it, and tie knots along the string. That is a kamal, and with it a sailor could tell how far north or south he was.',
			'You hold the knot in your teeth and push the card away until the string is tight. The bottom edge sits on the horizon. If the Pole Star touches the top edge, the star is at the height that knot stands for.',
			'The height of the Pole Star changes as you sail north or south, and hardly changes when you sail east or west. So each knot could stand for a port. To get home, you sailed until the star matched the knot for home, then turned and followed that line until land appeared.',
			'It has one job, no numbers to read, and it fits in a pocket. The string does the difficult part: it keeps the card at the same distance from the eye every time, so tonight can be compared with last night.',
		),
	),
	array(
		'slug' => 'when-a-page-turns-around', 'lang' => 'en', 'pair' => '', 'topic' => 'technology', 'image' => 'mirror',
		'title' => 'What should move when a web page turns right to left',
		'excerpt' => 'Mirroring a page for Arabic is more than flipping it. Some things must turn, and some must stay exactly where they are.',
		'body' => array(
			'Open the same website in English and in Arabic and it should feel like the same place seen from the other door. The menu that began on the left begins on the right. The picture beside the text changes sides. The reader starts at the correct corner without thinking about it.',
			'## What turns',
			'Anything that follows the order of reading should turn: columns, menus, the space before a list, and the arrow that means next. Modern style sheets make this easier. Instead of left and right, you write start and end, and the browser works out which side that is.',
			'This site is built that way. There is one style sheet, with no second copy for Arabic.',
			'## What stays',
			'Numbers keep their order. A phone number that is reversed is a wrong number. A logo stays as it was drawn. A play button still points right, because it copies the direction of tape through a machine and not the direction of a sentence.',
			'> The hard part is not the turning. It is knowing what the reader expects to hold still.',
			'## Where it goes wrong',
			'The most common mistakes are small. An English name inside an Arabic sentence pushes the full stop to the wrong end. A form field for an email address starts from the wrong side. A shadow or a gradient falls the opposite way from the rest of the page.',
			'You find these by using the page, not by looking at a picture of it. Fill in the form. Open the menu with the keyboard. Make the window narrow. If you do not read Arabic, sit beside someone who does and watch where they hesitate.',
		),
	),
	array(
		'slug' => 'dhow-planks-first', 'lang' => 'en', 'pair' => '', 'topic' => 'places', 'image' => 'dhow',
		'title' => 'A dhow is built from the outside in',
		'excerpt' => 'Most people would start with the skeleton. The traditional boatbuilder starts with the skin.',
		'body' => array(
			'If you were asked to build a wooden boat, you would probably begin with a keel and ribs, then nail planks over them. Traditional dhow builders worked the other way. They laid the keel, raised the planks edge to edge until the hull had its shape, and only then fitted the ribs inside.',
			'This means the shape was never drawn. It was in the eye and hands of the master builder, who judged each plank against the one below it.',
			'Older boats were not nailed at all. The planks were sewn together with cord made from coconut fibre. A sewn hull can bend a little, which helps when a loaded boat is pulled up on a beach.',
			'Dhows are still built and repaired in the Gulf, now with metal fastenings and engines. Stand beside one on its supports and look along the side. The curve is even from end to end, and nobody measured it on paper.',
		),
	),
	array(
		'slug' => 'ar-crossing-the-creek', 'lang' => 'ar', 'pair' => 'creek', 'topic' => 'places', 'image' => 'creek',
		'title' => 'أقصر رحلة بحرية في دبي تعبر المدينة كلها',
		'excerpt' => 'تنقلك العبرة من ديرة إلى بر دبي في دقائق. اجلس على المقعد الخشبي وسترى كيف كبر المكان.',
		'body' => array(
			'تنزل إلى العبرة ولا تصعد إليها. القارب منخفض ومفتوح، في وسطه مقعد طويل وفوقه سقف مستوٍ للظل. لا بوابة تذاكر ولا رقم مقعد. تجلس حيث ترك آخر راكب مكانًا، ووجهك إلى الماء.',
			'الخور هو سبب وجود المدينة هنا. إنه لسان من ماء البحر يدخل من الخليج، وظل زمنًا طويلًا المكان المحمي الوحيد لتفريغ القوارب على هذا الجزء من الساحل. كبرت ديرة على ضفة وبر دبي على الأخرى، وقامت العبرة بعمل الجسر قبل أن يُبنى جسر.',
			'## إلى أين تنظر',
			'إن انطلقت من بر دبي فانظر خلفك أولًا. الأبراج المربعة فوق بيوت الفهيدي هي البراجيل، بُنيت لتلتقط الهواء وترسله إلى الغرف. ثم انظر أمامك إلى رصيف ديرة، حيث تصطف السفن الخشبية وتنتظر البضائع على الرصيف.',
			'> في منتصف الطريق تصبح الضفتان على مسافة واحدة، ولا تبدو إحداهما أهم من الأخرى.',
			'من السيارة يبدو الخور شيئًا تمر فوقه أو تحته. أما من المقعد فهو واسع ومزدحم وفيه بعض الموج، ومعظم من يجلس بجانبك في طريقه إلى العمل.',
			'## متى تذهب',
			'آخر العصر أجمل ضوءًا وأكثر حركة على الماء. اعبر مرة وهاتفك في يدك، وارجع وهو في جيبك. الرحلة الثانية هي التي ستتذكرها.',
		),
	),
	array(
		'slug' => 'ar-wind-tower', 'lang' => 'ar', 'pair' => 'tower', 'topic' => 'design', 'image' => 'tower',
		'title' => 'كيف يبرّد البرجيل الغرفة بلا آلة',
		'excerpt' => 'لا أجزاء متحركة في البرجيل. سر عمله أن الهواء الساخن والهواء المتحرك يتصرفان بطريقة يمكن توقعها.',
		'body' => array(
			'يشبه البرجيل مدخنة مفتوحة من جهاتها الأربع. وهو قريب من ذلك فعلًا، غير أنه يُدخل الهواء كما يُخرجه.',
			'في الداخل جداران متقاطعان من زاوية إلى زاوية يقسمان البرج إلى أربع قنوات. من أي جهة هبّت الريح وجدت جانبًا يواجهها، فتصطدم بالجدار وتنزل في القناة إلى الغرفة. وفي الجهة المقابلة يكون الضغط أقل، فيُسحب الهواء القديم إلى أعلى ويخرج.',
			'## لماذا الارتفاع مهم',
			'الريح أبطأ قرب الأرض لأن المباني تعترضها، أما البرج فيصل إلى الهواء الأسرع فوق الأسطح. وهو يلتقط غبارًا أقل، لأن الرمل يتحرك منخفضًا.',
			'> الإحساس بالبرودة يأتي في معظمه من حركة الهواء على الجلد، لا من انخفاض الحرارة على المقياس.',
			'لهذا كانت المجالس تحت الفتحة مباشرة. لم يحاول التصميم أن يبرّد البيت كله، بل صنع مكانًا واحدًا ممتازًا للجلوس، فجاء الناس إليه.',
		),
	),
	array(
		'slug' => 'ar-two-alphabets-one-line', 'lang' => 'ar', 'pair' => 'letters', 'topic' => 'design', 'image' => 'letters',
		'title' => 'حرفان على سطر واحد، ولماذا يبدو أحدهما أصغر',
		'excerpt' => 'اكتب العربية والإنجليزية بالمقاس نفسه ولن تتساويا. الأرقام متفقة، لكن العين لا توافق.',
		'body' => array(
			'ضع كلمة إنجليزية بجانب كلمة عربية وأعطهما حجم الخط نفسه، وستبدو العربية أصغر في الغالب. لا يوجد خطأ. حجم الخط يقيس المربع الذي يجلس فيه الحرف، لا الحرف نفسه.',
			'الحرف اللاتيني الصغير يأخذ معظم ذلك المربع. أما الحروف العربية فتجلس منخفضة ثم تمتد بعيدًا فوق السطر وتحته، فيترك المربع مساحة للطرفين، ويبقى لجسم الكلمة مكان أقل.',
			'## ثلاثة حلول ناجحة',
			'اختر عائلة خطوط رُسم فيها الحرفان معًا، فيتفق سُمك الخطوط من البداية.',
			'أعطِ العربية مسافة أكبر بين السطور، حتى لا تلمس نقاط سطرٍ ذيول السطر الذي قبله.',
			'ألغِ التباعد بين الحروف في العربية تمامًا. الحروف متصلة، وإبعادها يكسر الكلمة.',
			'> المطلوب ألا يبدو أحد الخطين ترجمةً للآخر.',
			'ثم اختبر النتيجة ببساطة: ابتعد حتى لا تستطيع قراءة الكلمتين. إن بدا أحد الجانبين أغمق أو أصغر فواصل الضبط.',
		),
	),
);
