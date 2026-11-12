<?php
/**
 * Long-form, keyword-focused default content: courses, FAQs, instructor bios, About, blog articles.
 * Written into posts once (never overwrites edited content). Edit in WP Admin afterwards.
 *
 * @package goonjtheme
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Render a simple section array into block-editor markup.
 * Each item: array( 'h' => heading ) | array( 'p' => text ) | array( 'ul' => array of items ).
 */
function goonj_blocks( $items ) {
	$out = array();
	foreach ( $items as $it ) {
		if ( isset( $it['h'] ) ) {
			$out[] = "<!-- wp:heading -->\n<h2 class=\"wp-block-heading\">" . $it['h'] . "</h2>\n<!-- /wp:heading -->";
		} elseif ( isset( $it['h3'] ) ) {
			$out[] = "<!-- wp:heading {\"level\":3} -->\n<h3 class=\"wp-block-heading\">" . $it['h3'] . "</h3>\n<!-- /wp:heading -->";
		} elseif ( isset( $it['p'] ) ) {
			$out[] = "<!-- wp:paragraph -->\n<p>" . $it['p'] . "</p>\n<!-- /wp:paragraph -->";
		} elseif ( isset( $it['ul'] ) ) {
			$li = '';
			foreach ( $it['ul'] as $x ) {
				$li .= "<!-- wp:list-item -->\n<li>" . $x . "</li>\n<!-- /wp:list-item -->\n";
			}
			$out[] = "<!-- wp:list -->\n<ul class=\"wp-block-list\">" . $li . "</ul>\n<!-- /wp:list -->";
		}
	}
	return implode( "\n\n", $out );
}

/**
 * Per-course SEO keyword (used for H1/title), long description and FAQs.
 */
function goonj_course_content() {
	return array(
		'guitar'               => array(
			'keyword' => 'Guitar Classes',
			'body'    => array(
				array( 'h' => 'Acoustic guitar classes for beginners and beyond' ),
				array( 'p' => 'Our guitar classes are built for people who want to actually play songs — not just memorise chords. Whether you have never held a guitar or you are a self-taught player stuck at the same three chords, you learn with a mentor who corrects your technique in real time and gives you a clear path from one level to the next.' ),
				array( 'p' => 'Classes are taught by <strong>Malay Biswas</strong>, who has 8 years of teaching experience and has taught guitar students from all over India. You can join an offline batch at our studio or take live online guitar lessons from home, in a small group of up to 4 students or 1-on-1.' ),
				array( 'h' => 'Who these guitar lessons are for' ),
				array( 'ul' => array( 'Complete beginners who want a structured start', 'Self-taught players who want to fix bad habits and fill gaps', 'Students who want to sing and play at the same time', 'Anyone preparing for performances, college fests or jam sessions' ) ),
				array( 'h' => 'What the guitar course covers' ),
				array( 'h3' => 'Stage 1 — Foundations' ),
				array( 'p' => 'Posture, holding the pick, tuning your guitar, finger exercises and your first open chords (E, A, D, G, C, Em, Am). You will learn basic down-up strumming and play your first simple songs within the first few weeks.' ),
				array( 'h3' => 'Stage 2 — Rhythm and songs' ),
				array( 'p' => 'Smooth chord changes, common strumming patterns used in Bollywood, pop and rock songs, reading chord charts and tabs, and an introduction to barre chords and fingerpicking.' ),
				array( 'h3' => 'Stage 3 — Playing with confidence' ),
				array( 'p' => 'Barre chords, scales for lead playing, simple solos and riffs, arranging songs on your own, and playing along with backing tracks and other musicians.' ),
				array( 'h' => 'Guitar class fees' ),
				array( 'p' => 'Group guitar classes (batch of 4): <strong>₹3,000 per month</strong>. Individual guitar classes: <strong>₹750 per class</strong>. Both formats are available online and offline.' ),
				array( 'h' => 'Need a guitar? We’ll help you choose' ),
				array( 'p' => 'Not sure which guitar to buy? We help you find the right one for your level, hands and budget, so you don’t waste money on an instrument that’s hard to play.' ),
			),
			'faqs'    => array(
				array( 'How long does it take to learn guitar?', 'Most beginners can play simple songs with open chords within 4–8 weeks of regular practice. Playing comfortably with barre chords and basic lead usually takes 6–12 months, depending on how often you practise.' ),
				array( 'Are online guitar classes as effective as offline?', 'Yes, for most students. Our online guitar classes are live, so your mentor can see your hands and correct your technique. Offline classes at the studio suit students who prefer in-person attention or don’t have a quiet space at home.' ),
				array( 'Do I need my own guitar to join?', 'You’ll need a guitar to practise at home. If you don’t have one yet, we’ll help you pick the right guitar for your level and budget before you buy.' ),
				array( 'Acoustic or electric — which guitar should I start with?', 'Acoustic guitar is the most common starting point for songs and singing along. If you mainly love rock, blues or lead playing, you can start directly with our Electric Guitar course.' ),
			),
		),
		'electric-guitar'      => array(
			'keyword' => 'Electric Guitar Classes',
			'body'    => array(
				array( 'h' => 'Electric guitar lessons — riffs, solos and tone' ),
				array( 'p' => 'Our electric guitar classes are for players who want to play rock, blues, metal, funk and modern lead guitar. You learn the techniques that make electric guitar sound the way it does — palm muting, bends, vibrato, legato and clean, controlled soloing — along with how to get great tone from your amp and effects.' ),
				array( 'p' => 'You learn with <strong>Tarun Kudia</strong>, a <strong>Rockschool London certified guitarist</strong> with 7 years of teaching experience who has taught students from overseas. His lessons combine hands-on technique with practical music theory, so you understand what you are playing and can create your own riffs and solos.' ),
				array( 'h' => 'What you will learn' ),
				array( 'ul' => array( 'Power chords, riffs and palm-muted rhythm playing', 'Pentatonic and major scales across the fretboard', 'Bends, slides, vibrato, hammer-ons and pull-offs', 'Improvising solos over backing tracks', 'Amp settings, distortion, effects pedals and tone shaping', 'Guidance for Rockschool-style graded exams' ) ),
				array( 'h' => 'Who this course is for' ),
				array( 'p' => 'Beginners who want to start directly on electric guitar, acoustic players switching to electric, and intermediate players who want to break out of the “box” and solo with confidence.' ),
				array( 'h' => 'Electric guitar class fees' ),
				array( 'p' => 'Group classes (batch of 4): <strong>₹3,000 per month</strong>. Individual classes: <strong>₹750 per class</strong>. Available online and offline at our studio.' ),
				array( 'h' => 'Help choosing your gear' ),
				array( 'p' => 'Don’t own an electric guitar or amp yet? We’ll help you choose the right guitar, amp and pedals for your style and budget.' ),
			),
			'faqs'    => array(
				array( 'Can a complete beginner start with electric guitar?', 'Yes. Electric guitar strings are lighter and easier to press than acoustic strings, so many beginners find it a comfortable place to start.' ),
				array( 'Do you prepare students for Rockschool exams?', 'Your instructor, Tarun Kudia, is Rockschool London certified and can guide you through Rockschool-style graded material if you want an exam pathway.' ),
				array( 'Can I learn electric guitar online?', 'Yes. Online electric guitar lessons are live, and your mentor will also help you set up your amp or audio interface for clear sound on calls.' ),
				array( 'What is the fee for electric guitar classes?', 'Group classes are ₹3,000 per month (batch of 4) and individual classes are ₹750 per class.' ),
			),
		),
		'ukulele'              => array(
			'keyword' => 'Ukulele Classes',
			'body'    => array(
				array( 'h' => 'Ukulele classes — the fastest way to start making music' ),
				array( 'p' => 'The ukulele has only four nylon strings, simple chord shapes and a happy, bright sound — which makes it one of the easiest instruments to learn. In our ukulele classes, most students are strumming and singing their first songs within the first few classes.' ),
				array( 'p' => 'Lessons are taught by <strong>Malay Biswas</strong>, who has 8 years of experience teaching students from all over India, both online and offline.' ),
				array( 'h' => 'What you will learn' ),
				array( 'ul' => array( 'Tuning (GCEA) and holding the ukulele correctly', 'Essential chords — C, Am, F, G and more', 'Island strum and other popular strumming patterns', 'Singing while you play', 'Fingerpicking and simple melodies', 'Popular Bollywood and English songs' ) ),
				array( 'h' => 'Great for beginners of every age' ),
				array( 'p' => 'Ukulele is a great first instrument for anyone who wants quick results, and a fun second instrument for guitar players. Because the instrument is small and light, it is also easy to carry to class and practise anywhere.' ),
				array( 'h' => 'Ukulele class fees' ),
				array( 'p' => 'Group classes (batch of 4): <strong>₹2,500 per month</strong>. Individual classes: <strong>₹650 per class</strong>. Online and offline.' ),
			),
			'faqs'    => array(
				array( 'Is ukulele easier than guitar?', 'For most beginners, yes. It has four soft nylon strings and simpler chord shapes, so you can play songs sooner.' ),
				array( 'Do I need to buy a ukulele first?', 'You’ll need one to practise. Ukuleles are affordable, and we’ll help you pick a good one for your budget.' ),
				array( 'What are the ukulele class fees?', 'Group classes are ₹2,500 per month (batch of 4) and individual classes are ₹650 per class.' ),
			),
		),
		'keyboard'             => array(
			'keyword' => 'Keyboard Classes',
			'body'    => array(
				array( 'h' => 'Keyboard classes — play melodies and chords from day one' ),
				array( 'p' => 'Our keyboard classes teach you to play the songs you love using both hands — melody in the right hand and chords in the left. You also learn to use the rhythms, styles and voices of a modern keyboard so your playing sounds full and complete.' ),
				array( 'p' => 'You learn with <strong>Mayank Shanker</strong>, a <strong>Gandharva Mahavidyalaya graduate</strong> with 12 years of teaching experience and more than 300 students taught.' ),
				array( 'h' => 'What you will learn' ),
				array( 'ul' => array( 'Correct hand position and finger technique', 'Reading notes in Western (staff) and Indian (sargam) notation', 'Major and minor chords, inversions and progressions', 'Hand independence — melody and chords together', 'Using rhythms, styles and auto-accompaniment', 'Bollywood, devotional and Western songs' ) ),
				array( 'h' => 'Keyboard or piano?' ),
				array( 'p' => 'Keyboard is ideal if you want to play popular songs quickly and enjoy rhythms and sounds. If you want a classical foundation, touch sensitivity and graded repertoire, take a look at our Piano course — both are taught by the same instructor.' ),
				array( 'h' => 'Keyboard class fees' ),
				array( 'p' => 'Group classes (batch of 4): <strong>₹3,000 per month</strong>. Individual classes: <strong>₹750 per class</strong>. Online and offline.' ),
			),
			'faqs'    => array(
				array( 'What is the difference between keyboard and piano classes?', 'Keyboard classes focus on songs, chords, rhythms and styles. Piano classes focus on classical technique, touch, dynamics, sight-reading and graded pieces.' ),
				array( 'Can I learn keyboard online?', 'Yes. Live online keyboard classes work well — you only need a keyboard and a phone or laptop camera pointed at your hands.' ),
				array( 'Which keyboard should I buy?', 'It depends on your goals and budget. We’ll help you choose a keyboard with the right number of keys and features for your course.' ),
			),
		),
		'piano'                => array(
			'keyword' => 'Piano Classes',
			'body'    => array(
				array( 'h' => 'Piano lessons with a strong classical foundation' ),
				array( 'p' => 'Our piano classes build proper technique from the start — posture, touch, dynamics and finger independence — so you can play expressively and progress steadily. Alongside classical pieces, you also learn contemporary and film music so practice stays enjoyable.' ),
				array( 'p' => 'Classes are taught by <strong>Mayank Shanker</strong>, a Gandharva Mahavidyalaya graduate with 12 years of teaching experience and 300+ students taught.' ),
				array( 'h' => 'What you will learn' ),
				array( 'ul' => array( 'Posture, hand shape and relaxed technique', 'Sight-reading treble and bass clef', 'Scales, arpeggios and finger exercises', 'Dynamics, phrasing and pedalling', 'Classical pieces and contemporary repertoire', 'Preparation support for graded piano exams' ) ),
				array( 'h' => 'Who these piano lessons are for' ),
				array( 'p' => 'Beginners who want to learn the right way from the start, students preparing for graded exams, and keyboard players who want to develop real piano technique.' ),
				array( 'h' => 'Piano class fees' ),
				array( 'p' => 'Group classes (batch of 4): <strong>₹3,000 per month</strong>. Individual classes: <strong>₹750 per class</strong>. Online and offline.' ),
			),
			'faqs'    => array(
				array( 'Do I need an acoustic piano at home?', 'No. A digital piano or a weighted keyboard is enough for practice, and we can help you choose one that suits your budget.' ),
				array( 'Do you help with piano grade exams?', 'Yes. Your instructor can guide you with graded repertoire, scales and sight-reading if you want to take exams.' ),
				array( 'What are the piano class fees?', 'Group classes are ₹3,000 per month (batch of 4) and individual classes are ₹750 per class.' ),
			),
		),
		'vocals'               => array(
			'keyword' => 'Vocal & Singing Classes',
			'body'    => array(
				array( 'h' => 'Singing classes — Hindustani classical and Western vocals' ),
				array( 'p' => 'Our vocal classes help you sing in tune, with control, range and confidence. Choose the style that suits you: <strong>classical vocals</strong> built on sur, raag and riyaaz, or <strong>Western vocals</strong> for pop, rock and contemporary singing. Both start with the same essentials — breathing, posture and pitch.' ),
				array( 'p' => '<strong>Classical vocals</strong> are taught by <strong>Malay Biswas</strong> (8 years of experience, students across India). <strong>Western vocals</strong> are taught by <strong>Mayank Shanker</strong> (12 years of experience, Gandharva Mahavidyalaya graduate, 300+ students).' ),
				array( 'h' => 'What you will learn' ),
				array( 'ul' => array( 'Breathing, posture and voice care', 'Pitch accuracy, sur and ear training', 'Daily riyaaz and warm-up routines', 'Expanding range and building a strong head and chest voice', 'Classical: alankars, raag basics, bandish and taans', 'Western: pop and rock styles, dynamics, belting basics', 'Mic technique and performing in front of an audience' ) ),
				array( 'h' => 'Can anyone learn to sing?' ),
				array( 'p' => 'Yes. Singing is a skill, and with the right exercises almost everyone can improve pitch, tone and control. Your mentor starts by understanding your voice and then builds a routine around it.' ),
				array( 'h' => 'Vocal class fees' ),
				array( 'p' => 'Group classes (batch of 4): <strong>₹3,000 per month</strong>. Individual classes: <strong>₹750 per class</strong>. Online and offline.' ),
			),
			'faqs'    => array(
				array( 'Should I learn classical or Western singing?', 'Classical singing gives an excellent foundation in pitch, breath and control. Western vocals suit pop, rock and contemporary styles. Tell us the music you love and we’ll recommend the right path.' ),
				array( 'Can I learn singing online?', 'Yes. Live online singing classes work very well — you only need a quiet room and headphones.' ),
				array( 'What are the vocal class fees?', 'Group classes are ₹3,000 per month (batch of 4) and individual classes are ₹750 per class.' ),
			),
		),
		'music-production'     => array(
			'keyword' => 'Music Production Course',
			'body'    => array(
				array( 'h' => 'Music production course — make, mix and finish your own tracks' ),
				array( 'p' => 'Our music production course takes you from an idea in your head to a finished track. You learn how to work inside a DAW, build beats, record vocals and instruments, arrange a full song and mix it so it sounds clean and balanced.' ),
				array( 'p' => 'The course is taught by <strong>Mayank Shanker</strong>, who brings 12 years of music teaching experience and a strong background in vocals, keys and arrangement.' ),
				array( 'h' => 'What you will learn' ),
				array( 'ul' => array( 'Setting up your DAW, audio interface and studio monitoring', 'Beat making, drum programming and MIDI', 'Recording vocals and live instruments', 'Song structure and arrangement', 'Sound selection, synths and samples', 'Mixing basics — EQ, compression, reverb and balance', 'Exporting and preparing a track for release' ) ),
				array( 'h' => 'Who this course is for' ),
				array( 'p' => 'Singers and songwriters who want to produce their own songs, instrumentalists who want to record their ideas, and aspiring producers and beatmakers starting from scratch.' ),
				array( 'h' => 'Course fees' ),
				array( 'p' => 'Music production fees depend on your goals and the format you choose. Send us an enquiry or WhatsApp us and we will share the details.' ),
			),
			'faqs'    => array(
				array( 'Do I need expensive equipment to learn music production?', 'No. A laptop, headphones and a DAW are enough to begin. Your mentor will guide you on what to add as you progress.' ),
				array( 'Do I need to know an instrument first?', 'It helps, but it isn’t required. You will learn the music basics you need for producing during the course.' ),
				array( 'Is the music production course available online?', 'Yes, it is available both online and offline.' ),
			),
		),
		'dj-course'            => array(
			'keyword' => 'DJ Course & DJ Training',
			'body'    => array(
				array( 'h' => 'DJ course — from your first mix to playing real events' ),
				array( 'p' => 'Our DJ course teaches the real craft of DJing — beatmatching, phrasing, clean transitions, using EQs and effects, and reading a crowd. You learn on DJ controllers and mixers and practise building sets that keep the floor moving.' ),
				array( 'p' => 'You train with <strong>DJ RudeFlex (Rishabh)</strong>, a working DJ with 5 years of experience who has managed celebrity events.' ),
				array( 'h' => 'DJ course levels and duration' ),
				array( 'ul' => array( '<strong>Beginner — 1 month — ₹25,000:</strong> equipment basics, beatmatching, simple transitions and your first mixes.', '<strong>Intermediate — 2 months — ₹35,000:</strong> phrasing, EQ mixing, effects, loops, genre blending and set building.', '<strong>Advanced — 2.5 months — ₹45,000:</strong> advanced transitions, live performance, crowd reading, recording mixes and preparing for gigs.' ) ),
				array( 'h' => 'What you will learn' ),
				array( 'ul' => array( 'DJ controller, mixer and software fundamentals', 'Beatmatching by ear and with sync', 'Phrasing and song structure for seamless mixes', 'EQ, filters, effects, loops and hot cues', 'Music selection and building a set', 'Reading and managing a crowd', 'Recording and sharing your mixes' ) ),
				array( 'h' => 'Help choosing your DJ gear' ),
				array( 'p' => 'Need a DJ controller? We’ll help you choose the right setup for your level and budget.' ),
			),
			'faqs'    => array(
				array( 'How long is the DJ course?', 'Beginner is 1 month, Intermediate is 2 months and Advanced is 2.5 months.' ),
				array( 'What are the DJ course fees?', 'Beginner ₹25,000, Intermediate ₹35,000 and Advanced ₹45,000.' ),
				array( 'Do I need my own DJ controller?', 'You’ll need one to practise at home. Your mentor will help you choose the right controller for your level and budget.' ),
				array( 'Can I learn DJing online?', 'Yes, the DJ course is available online and offline. Offline sessions at the studio give you hands-on time on the equipment.' ),
			),
		),
		'western-music-theory' => array(
			'keyword' => 'Western Music Theory Classes',
			'body'    => array(
				array( 'h' => 'Music theory classes — understand the music you play' ),
				array( 'p' => 'Music theory is the language behind every song. Our Western music theory classes explain notes, scales, chords and rhythm in a practical way, so you can read music, understand songs, improvise, write your own music and progress faster on any instrument or in singing.' ),
				array( 'p' => 'Classes are taught by <strong>Tarun Kudia</strong>, a Rockschool London certified guitarist with 7 years of teaching experience, who teaches theory with real musical examples rather than dry rules.' ),
				array( 'h' => 'What you will learn' ),
				array( 'ul' => array( 'Notes, the staff, clefs and reading music', 'Intervals, major and minor scales and modes', 'Chords, keys and common chord progressions', 'Rhythm, note values and time signatures', 'Harmony basics and how songs are built', 'Ear training and transcription', 'Preparation support for theory exams' ) ),
				array( 'h' => 'Who should take music theory' ),
				array( 'p' => 'Instrumentalists and singers who want to understand what they play, students preparing for graded theory exams, and songwriters and producers who want to write better music.' ),
				array( 'h' => 'Music theory class fees' ),
				array( 'p' => 'Group classes (batch of 4): <strong>₹3,000 per month</strong>. Individual classes: <strong>₹750 per class</strong>. Online and offline.' ),
			),
			'faqs'    => array(
				array( 'Do I need to play an instrument to learn music theory?', 'No, but it helps you apply what you learn. Many students take theory alongside an instrument or vocal course.' ),
				array( 'Is music theory hard?', 'Not when it is taught with real songs and examples. We build it up step by step.' ),
				array( 'Can I learn music theory online?', 'Yes. Music theory classes work very well online.' ),
			),
		),
	);
}

/**
 * Longer instructor bios.
 */
function goonj_instructor_bios() {
	return array(
		'tarun-kudia'    => goonj_blocks(
			array(
				array( 'p' => 'Tarun Kudia is the <strong>founder of Goonj The Guitar Gurukul</strong> and a <strong>Rockschool London certified guitarist</strong> with 7 years of teaching experience. A live-show performer, he has taught guitar students of all ages and levels in India and overseas, online and in person.' ),
				array( 'p' => 'Tarun’s lessons blend rock, blues and contemporary guitar styles with practical Western music theory and staff notation. Every class follows a clear structure — warm-ups, technique, theory, song learning and practice tips — so students don’t just copy shapes but understand why a riff or solo works and can create their own music.' ),
				array( 'h' => 'Teaches' ),
				array( 'ul' => array( 'Electric guitar — riffs, lead guitar, technique and tone', 'Acoustic and classical guitar foundations', 'Western music theory — staff notation, scales, chords, harmony and ear training', 'Guidance for Rockschool-style graded exams' ) ),
				array( 'h' => 'Languages' ),
				array( 'p' => 'English, Hindi and Punjabi.' ),
			)
		),
		'mayank-shanker' => goonj_blocks(
			array(
				array( 'p' => 'Mayank Shanker is a <strong>Gandharva Mahavidyalaya graduate</strong> with 12 years of teaching experience and more than <strong>300 students</strong> taught. He teaches Western vocals, keyboard, piano and music production at Goonj.' ),
				array( 'p' => 'His teaching combines classical discipline — pitch, notation and technique — with modern Western styles and studio skills. Whether a student wants to sing in tune, play their favourite songs on keys or produce a track from scratch, Mayank builds a step-by-step plan around their goals.' ),
				array( 'h' => 'Teaches' ),
				array( 'ul' => array( 'Western vocals and singing technique', 'Keyboard — chords, songs and styles', 'Piano — technique, reading and repertoire', 'Music production — DAW, recording, arrangement and mixing' ) ),
			)
		),
		'malay-biswas'   => goonj_blocks(
			array(
				array( 'p' => 'Malay Biswas has <strong>8 years of teaching experience</strong> and has taught students from all over India. He teaches acoustic guitar, ukulele and classical vocals at Goonj.' ),
				array( 'p' => 'Malay is known for a patient, step-by-step approach that makes complete beginners comfortable from the very first class. His students quickly move from basic chords to full songs, and his classical vocal training builds a strong foundation in sur, breath and riyaaz.' ),
				array( 'h' => 'Teaches' ),
				array( 'ul' => array( 'Acoustic guitar — chords, strumming, fingerpicking and songs', 'Ukulele — beginner-friendly chords, strums and songs', 'Classical vocals — sur, alankars, raag basics and riyaaz' ) ),
			)
		),
		'dj-rudeflex'    => goonj_blocks(
			array(
				array( 'p' => 'DJ RudeFlex, also known as <strong>Rishabh</strong>, is a working DJ with <strong>5 years of experience</strong> who has managed celebrity events. He leads the Goonj DJ Course across Beginner, Intermediate and Advanced levels.' ),
				array( 'p' => 'His training is built on what actually happens behind the decks at real events — beatmatching, smooth transitions, reading the crowd and building sets that keep energy high. Students learn the technical skills and the performance mindset needed to play live.' ),
				array( 'h' => 'Teaches' ),
				array( 'ul' => array( 'DJ controller and mixer fundamentals', 'Beatmatching, phrasing and transitions', 'Effects, loops and set building', 'Live performance and crowd reading' ) ),
			)
		),
	);
}

/**
 * About page content.
 */
function goonj_about_content() {
	return goonj_blocks(
		array(
			array( 'p' => 'Goonj (गूंज) means <em>echo</em> — the sound that stays with you long after the note is played. That is what we want music to be for every student who learns with us at <strong>Goonj The Guitar Gurukul</strong>.' ),
			array( 'p' => 'Guitar is at the heart of our name — and today our mentors teach <strong>acoustic guitar, electric guitar, ukulele, keyboard, piano, classical and Western vocals, music production, DJing and Western music theory</strong> — online and offline, in small groups or 1-on-1.' ),
			array( 'h' => 'The gurukul way, for modern learners' ),
			array( 'p' => 'A gurukul is built on a close bond between teacher and student. We keep that spirit alive with small batches of no more than 4 students, mentors who know every learner by name, and a learning plan that adapts to each student’s goals and pace — whether you are a beginner, a hobbyist or preparing for exams and performances.' ),
			array( 'h' => 'Learn from working musicians' ),
			array( 'p' => 'Our team includes a Rockschool London certified guitarist, a Gandharva Mahavidyalaya graduate who has taught 300+ students, a guitar and classical vocal teacher who has taught learners across India, and a DJ who has managed celebrity events. Together they bring more than 30 years of teaching and performing experience.' ),
			array( 'h' => 'Online or offline — your choice' ),
			array( 'p' => 'Every course is available at our studio and as live online classes. Online students get the same mentors, the same curriculum and the same personal feedback as students who learn in person.' ),
			array( 'h' => 'Help choosing the right instrument' ),
			array( 'p' => 'Buying a first instrument is confusing. We help every student find the right guitar, keyboard or DJ controller for their level, style and budget, so you buy once and buy right.' ),
		)
	);
}

/**
 * Blog articles (keyword-targeted).
 */
function goonj_blog_posts() {
	return array(
		'how-long-does-it-take-to-learn-guitar' => array(
			'title'   => 'How Long Does It Take to Learn Guitar? A Realistic Timeline',
			'excerpt' => 'A realistic, week-by-week timeline for learning guitar as a beginner — and how classes and practice speed it up.',
			'body'    => array(
				array( 'p' => '“How long will it take me to learn guitar?” is the most common question we hear from new students. The honest answer: it depends on how often you practise and what “learning guitar” means to you. Here is a realistic timeline for beginners who practise 20–30 minutes a day and take regular guitar classes.' ),
				array( 'h' => 'Weeks 1–4: Getting comfortable' ),
				array( 'p' => 'You learn to hold the guitar, tune it, and play your first open chords such as E minor, A minor, D, G and C. Your fingertips will feel sore at first — that is normal and goes away within two to three weeks as calluses form. By the end of the first month, most students can play one or two simple songs slowly.' ),
				array( 'h' => 'Months 2–3: Playing real songs' ),
				array( 'p' => 'Chord changes become smoother, strumming patterns feel natural and you can play along with recordings. This is when guitar starts to feel fun, because you can play songs people recognise.' ),
				array( 'h' => 'Months 4–6: Barre chords and beyond' ),
				array( 'p' => 'Barre chords, fingerpicking and basic scales open up thousands of songs. Many students also start singing while playing at this stage.' ),
				array( 'h' => 'Months 6–12: Confident player' ),
				array( 'p' => 'You can learn new songs on your own, play simple lead parts and riffs, and jam with other musicians. From here, progress depends on the style you want to master — acoustic fingerstyle, rock, blues or lead guitar.' ),
				array( 'h' => 'What speeds up learning' ),
				array( 'ul' => array( 'Short daily practice beats one long session a week', 'A teacher who corrects technique early saves months of fixing bad habits', 'Learning songs you love keeps you motivated', 'Small group or 1-on-1 classes give you accountability' ) ),
				array( 'p' => 'At Goonj The Guitar Gurukul, our guitar classes follow a clear stage-by-stage plan, online or offline, and we help you find the right guitar for your budget. <a href="/courses/guitar/">Explore our guitar course</a>.' ),
			),
		),
		'acoustic-vs-electric-guitar-for-beginners' => array(
			'title'   => 'Acoustic vs Electric Guitar: Which Should a Beginner Choose?',
			'excerpt' => 'Acoustic or electric? Compare sound, comfort, cost and learning curve to choose the right first guitar.',
			'body'    => array(
				array( 'p' => 'Choosing between acoustic and electric guitar is one of the first decisions every beginner faces. Both are great choices — the right one depends on the music you love and how you want to play.' ),
				array( 'h' => 'Choose acoustic guitar if…' ),
				array( 'ul' => array( 'You want to sing and play Bollywood, pop or folk songs', 'You want an instrument you can pick up and play anywhere, without an amp', 'You enjoy strumming and fingerpicking' ) ),
				array( 'h' => 'Choose electric guitar if…' ),
				array( 'ul' => array( 'You love rock, blues, metal or funk', 'You want to play riffs and solos', 'You prefer lighter strings that are easier on your fingers' ) ),
				array( 'h' => 'Which is easier to learn?' ),
				array( 'p' => 'Electric guitars usually have lighter strings and lower action, so pressing chords is easier. Acoustic guitars build finger strength faster. Skills transfer both ways, so you can always switch later.' ),
				array( 'h' => 'Our advice' ),
				array( 'p' => 'Start with the guitar that matches the music that excites you — motivation matters more than anything else. If you are still unsure, talk to us — we’ll help you find the guitar that suits you best.' ),
				array( 'p' => 'See our <a href="/courses/guitar/">acoustic guitar classes</a> and <a href="/courses/electric-guitar/">electric guitar classes</a>.' ),
			),
		),
		'online-vs-offline-music-classes' => array(
			'title'   => 'Online vs Offline Music Classes: Which Is Right for You?',
			'excerpt' => 'The pros and cons of online and offline music classes for guitar, keyboard, vocals and more.',
			'body'    => array(
				array( 'p' => 'Live online music classes have become a serious option for learning guitar, keyboard, piano and singing. But is online as good as learning in person? Here is how to decide.' ),
				array( 'h' => 'Benefits of online music classes' ),
				array( 'ul' => array( 'No travel — learn from home and save time', 'Flexible timings that fit school, college or work', 'Learn from experienced mentors wherever you live', 'Practise on your own instrument in your own space' ) ),
				array( 'h' => 'Benefits of offline music classes' ),
				array( 'ul' => array( 'Hands-on correction of posture and technique', 'Hands-on time on studio gear during class', 'Playing and jamming with other students', 'Fewer distractions than learning at home' ) ),
				array( 'h' => 'Which instruments work best online?' ),
				array( 'p' => 'Guitar, ukulele, keyboard, piano, vocals and music theory all work very well online with live classes. DJing and music production benefit from some studio time because of the equipment involved.' ),
				array( 'h' => 'Can’t decide? Try both' ),
				array( 'p' => 'At Goonj The Guitar Gurukul, every course is available online and offline, with the same mentors and curriculum. Many students mix both. <a href="/contact/">Talk to us</a> and we will help you pick.' ),
			),
		),
		'how-to-choose-your-first-guitar' => array(
			'title'   => 'How to Choose Your First Guitar (Without Wasting Money)',
			'excerpt' => 'A beginner’s checklist for buying your first guitar — size, action, strings, budget and what to avoid.',
			'body'    => array(
				array( 'p' => 'Buying your first guitar can be confusing. A poorly set-up guitar is one of the most common reasons beginners give up — it hurts to play and never sounds right. Here is what to look for.' ),
				array( 'h' => '1. Decide acoustic, electric or classical' ),
				array( 'p' => 'Acoustic (steel-string) suits songs and strumming, electric suits rock and lead, and classical (nylon-string) is softer on fingers and great for fingerstyle and younger learners.' ),
				array( 'h' => '2. Check the action' ),
				array( 'p' => 'Action is the height of the strings above the fretboard. High action makes chords painful. Ask for a guitar with low, comfortable action or get it set up after purchase.' ),
				array( 'h' => '3. Pick the right size' ),
				array( 'p' => 'Smaller learners may be more comfortable on a 3/4 size guitar. Adults usually play full-size instruments.' ),
				array( 'h' => '4. Don’t overspend — or underspend' ),
				array( 'p' => 'Very cheap guitars often have tuning and playability problems. A reliable entry-level guitar from a known brand is a better investment than either extreme.' ),
				array( 'h' => '5. Learn first, buy later' ),
				array( 'p' => 'The smartest move is to start lessons before you buy. At Goonj, we help every student find the right instrument for their level and budget, so you buy once and buy right. <a href="/courses/guitar/">Start guitar classes</a>.' ),
			),
		),
		'what-you-learn-in-a-dj-course' => array(
			'title'   => 'What Do You Learn in a DJ Course? Levels, Skills and Duration',
			'excerpt' => 'What a DJ course actually covers — from beatmatching to live sets — and how long each level takes.',
			'body'    => array(
				array( 'p' => 'DJing looks simple from the dance floor, but great DJs combine technical skill, musical knowledge and the ability to read a crowd. A structured DJ course helps you learn these skills properly and much faster than trial and error.' ),
				array( 'h' => 'Beginner level (1 month)' ),
				array( 'p' => 'You learn your way around a DJ controller and mixer, how tracks are structured, beatmatching and simple transitions. By the end, you can put together a basic mix.' ),
				array( 'h' => 'Intermediate level (2 months)' ),
				array( 'p' => 'You move on to phrasing, EQ mixing, filters, effects, loops and hot cues, and start building sets that flow from one track to the next across genres.' ),
				array( 'h' => 'Advanced level (2.5 months)' ),
				array( 'p' => 'You focus on performance — advanced transitions, reading and managing a crowd, recording mixes and preparing for real gigs and events.' ),
				array( 'h' => 'Do you need your own equipment?' ),
				array( 'p' => 'You’ll want a controller to practise at home. A good mentor will help you choose one that fits your level and budget.' ),
				array( 'p' => 'The Goonj DJ Course is taught by DJ RudeFlex (Rishabh), a working DJ who has managed celebrity events. Fees: Beginner ₹25,000, Intermediate ₹35,000, Advanced ₹45,000. <a href="/courses/dj-course/">See the DJ course</a>.' ),
			),
		),
	);
}
