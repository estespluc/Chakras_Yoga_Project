<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class PostureSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        //Postures table
        DB::table('postures')->insert(
            [
                [
                    //'id' => 1,
                    'type' => 'consecration',
                    'name_en' => 'Initial Consecration',
                    'name_es' => 'Consagración Inicial',
                    'description_en' => 'Sitting in a meditation posture, focus on your heart area, connect with your inner essence. Consecrate all the benefits of this practice to the superior force.',
                    'description_es' => 'Sentado en postura de meditación, enfoca tu atención en el área del corazón y conecta con tu esencia interior. Consagra todos los beneficios de esta práctica a la fuerza superior.',
                    'image' => 'consecration_Image.png',
                    'order' => 0,
                    'min_time' => 2,
                    'opt_time' => 4,
                    'awareness_en' => 'Consecration of the practice to the superior force.',
                    'awareness_es' => 'Consagración de la práctica a la fuerza superior.',
                ],
                
                [
                    //'id' => 2,
                    'type' => 'relaxation',
                    'name_en' => 'Savasana',
                    'name_es' => 'Savasana',
                    'description_en' => 'Lie down in Savasana (Corpse Pose), close your eyes, and take deep, slow breaths to settle the body and mind. 
                    Bring attention to your toes, feet, and legs. Consciously relax them, letting go of any tension. 
                    Soften your hips, pelvis, and lower back, allowing them to sink into the ground. 
                    Feel the rise and fall of your breath, relaxing the belly and heart center. 
                    Release any tightness in your shoulders, arms, wrists, and fingers. 
                    Let go of tension in the neck, jaw, cheeks, and forehead. Allow your tongue to rest naturally. 
                    Soften your scalp and bring awareness to your thoughts, letting them drift without attachment. 
                    Experience a deep sense of relaxation as your whole body feels weightless and still. 
                    Gently bring awareness back, wiggle fingers and toes, and stretch before slowly sitting up.',
                        'description_es' => 'Túmbate en Savasana (Postura del cadáver), cierra los ojos y respira profundamente y con lentitud para relajar cuerpo y mente. 
                    Lleva la atención a los dedos de los pies, pies y piernas. Relájalos conscientemente, soltando cualquier tensión. 
                    Suaviza las caderas, la pelvis y la parte baja de la espalda, permitiendo que se hundan en el suelo. 
                    Siente el vaivén de tu respiración, relajando el abdomen y el centro del corazón. 
                    Libera cualquier tensión en hombros, brazos, muñecas y dedos. 
                    Relaja cuello, mandíbula, mejillas y frente. Deja que la lengua repose de forma natural. 
                    Suaviza el cuero cabelludo y observa tus pensamientos sin aferrarte a ellos. 
                    Disfruta de una profunda relajación mientras tu cuerpo se siente ligero e inmóvil. 
                    Vuelve con suavidad, mueve los dedos de manos y pies y estírate antes de incorporarte lentamente.',
                    'image' => '99_Savasana.png',
                    'order' => 99,
                    'min_time' => 5,
                    'opt_time' => 10,
                    'awareness_en' => 'Relaxation of physical and energetic body after the practice.',
                    'awareness_es' => 'Relajación del cuerpo físico y energético tras la práctica.',
                ],
                
                [
                    //'id' => 3,
                    'type' => 'meditation',
                    'name_en' => 'Meditation',
                    'name_es' => 'Meditación',
                    'description_en' => 'Sit in a cross-legged position or on a chair with a straight spine. Close your eyes and rest your hands gently on your knees or lap. 
                    Take a deep inhale through your nose, hold for a moment, and exhale slowly. Repeat, allowing your breath to become natural and rhythmic. 
                    Bring awareness to your body, starting from your toes and moving upward. Relax each part, releasing tension as you go. 
                    Let go of thoughts of the past or future. If your mind wanders, gently bring it back to the present moment, using your breath as an anchor. 
                    Repeat a calming word (e.g., "peace" or "Om") or visualize a serene place, such as a quiet beach or a peaceful forest. 
                    Sit in complete awareness, observing thoughts as they come and go without attachment or judgment. 
                    Slowly deepen your breath, wiggle your fingers, and gently open your eyes. 
                    Take a moment to appreciate the sense of calm before resuming your day.',
                        'description_es' => 'Siéntate con las piernas cruzadas o en una silla con la espalda recta. Cierra los ojos y apoya suavemente las manos sobre las rodillas o el regazo. 
                    Inhala profundamente por la nariz, mantén un momento y exhala lentamente. Repite dejando que tu respiración se vuelva natural y rítmica. 
                    Lleva la atención al cuerpo, desde los pies hacia arriba. Relaja cada parte, soltando tensiones a medida que avanzas. 
                    Deja ir los pensamientos del pasado o del futuro. Si tu mente se dispersa, tráela con suavidad al momento presente usando la respiración como ancla. 
                    Repite una palabra calmante (como "paz" u "Om") o visualiza un lugar sereno, como una playa tranquila o un bosque en calma. 
                    Permanece en plena consciencia, observando los pensamientos tal como vienen y van, sin apego ni juicio. 
                    Profundiza tu respiración poco a poco, mueve los dedos y abre los ojos con suavidad. 
                    Tómate un momento para apreciar la calma antes de continuar con tu día.',
                    'image' => '100_Meditation.png',
                    'order' => 100,
                    'min_time' => 10,
                    'opt_time' => 20,
                    'awareness_en' => 'Meditation process to bring stillness and awareness.',
                    'awareness_es' => 'Proceso de meditación para cultivar la quietud y la consciencia.',
                ],
                
                [
                    //'id' => 4,
                    'type' => 'warm_up',
                    'name_en' => 'Head Circles',
                    'name_es' => 'Círculos con la Cabeza',
                    'description_en' => 'Stand upright and rotate your head clockwise three times, focusing your attention on the neck area. 
                    Pause and become aware of the sensations in the throat. 
                    Then rotate your head counterclockwise three times.',
                    'description_es' => 'De pie, gira la cabeza en el sentido de las agujas del reloj tres veces, enfocando la atención en la zona del cuello. 
                    Detente y toma conciencia de las sensaciones en la garganta. 
                    Después, gira la cabeza en sentido contrario tres veces.',
                    'image' => '01_Head_circles.png',
                    'order' => 1,
                    'min_time' => 1,
                    'opt_time' => 1,
                    'awareness_en' => 'Focus your attention on the neck area.',
                    'awareness_es' => 'Enfoca tu atención en la zona del cuello.',
                ],
                
                [
                    //'id' => 5,
                    'type' => 'warm_up',
                    'name_en' => 'Head Diagonal',
                    'name_es' => 'Cabeza en Diagonal',
                    'description_en' => 'Stand upright and move your head twice to the left, twice to the right, twice to the left diagonal, twice to the right diagonal, and twice to the center. 
                    Repeat the cycle for one minute.',
                    'description_es' => 'De pie, mueve la cabeza dos veces a la izquierda, dos veces a la derecha, dos veces en diagonal izquierda, dos en diagonal derecha y dos veces al centro. 
                    Repite el ciclo durante un minuto.',
                    'image' => '02_Head_Diagonal.png',
                    'order' => 2,
                    'min_time' => 1,
                    'opt_time' => 1,
                    'awareness_en' => 'Focus your attention on the top of your head.',
                    'awareness_es' => 'Enfoca tu atención en la parte superior de la cabeza.',
                ],
                
                [
                    //'id' => 6,
                    'type' => 'warm_up',
                    'name_en' => 'Head Lateral',
                    'name_es' => 'Cabeza Lateral',
                    'description_en' => 'Stand upright and tilt your head to the left and right, trying to touch your shoulder with your ear. 
                    Repeat the cycle for one minute.',
                    'description_es' => 'De pie, inclina la cabeza hacia la izquierda y la derecha intentando tocar el hombro con la oreja. 
                    Repite el ciclo durante un minuto.',
                    'image' => '03_Head_Lateral.png',
                    'order' => 3,
                    'min_time' => 1,
                    'opt_time' => 1,
                    'awareness_en' => 'Focus your attention between your eyes.',
                    'awareness_es' => 'Enfoca tu atención en el entrecejo.',
                ],
                
                [
                    //'id' => 7,
                    'type' => 'warm_up',
                    'name_en' => 'Shoulder Up and Down',
                    'name_es' => 'Hombros Arriba y Abajo',
                    'description_en' => 'Stand upright and alternately lift and lower your shoulders. 
                    Repeat the cycle for one minute.',
                    'description_es' => 'De pie, sube y baja los hombros de forma alterna. 
                    Repite el ciclo durante un minuto.',
                    'image' => '04_Shoulder_up_down.png',
                    'order' => 4,
                    'min_time' => 1,
                    'opt_time' => 1,
                    'awareness_en' => 'Focus your attention on the spine.',
                    'awareness_es' => 'Enfoca tu atención en la columna vertebral.',
                ],
                
                [
                    //'id' => 8,
                    'type' => 'warm_up',
                    'name_en' => 'Back Stretch',
                    'name_es' => 'Estiramiento de Espalda',
                    'description_en' => 'Stand upright with your legs apart. Inhale and bend forward from the hips as you exhale. 
                    Then inhale again as you come back up, placing your hands on your hips with straight arms. 
                    Notice the stretching along your back.',
                    'description_es' => 'De pie, con las piernas separadas, inhala y flexiona el cuerpo desde las caderas hacia abajo al exhalar. 
                    Luego, al inhalar, vuelve a subir y coloca las manos en las caderas con los brazos estirados. 
                    Percibe el estiramiento a lo largo de la espalda.',
                    'image' => '05_Back_stretch.png',
                    'order' => 5,
                    'min_time' => 1,
                    'opt_time' => 1,
                    'awareness_en' => 'Focus your attention on the energy flowing from the base of the spine to the top.',
                    'awareness_es' => 'Enfoca tu atención en la energía que fluye desde la base de la columna hasta la parte superior.',
                ],
                
                [
                    //'id' => 9,
                    'type' => 'warm_up',
                    'name_en' => 'Belly Point',
                    'name_es' => 'Punto del Abdomen',
                    'description_en' => 'Stand upright and locate the point on your belly two fingers below your central ribs. 
                    Press it with your right thumb and rotate clockwise for 30 seconds. 
                    Pause, notice the release of tension, then repeat with your left thumb counterclockwise.',
                    'description_es' => 'De pie, localiza el punto en el abdomen dos dedos por debajo de las costillas centrales. 
                    Presiónalo con el pulgar derecho y haz rotaciones en el sentido de las agujas del reloj durante 30 segundos. 
                    Detente, nota la liberación de tensión y repite con el pulgar izquierdo en sentido contrario.',
                    'image' => '06_Belly_Point.png',
                    'order' => 6,
                    'min_time' => 1,
                    'opt_time' => 1,
                    'awareness_en' => 'Focus your attention on the release of tension in the belly.',
                    'awareness_es' => 'Enfoca tu atención en la liberación de tensión en el abdomen.',
                ],
                
                [
                    //'id' => 10,
                    'type' => 'regular',
                    'name_en' => 'Padahastasana',
                    'name_es' => 'Padahastasana',
                    'description_en' => 'Stand with your feet together. Inhale and lift your arms. Exhale, bend forward from the hips, and slide your hands under your feet with the palms facing up.',
                    'description_es' => 'De pie, con los pies juntos, inhala y eleva los brazos. Exhala, inclínate hacia delante desde las caderas y desliza las manos bajo los pies con las palmas hacia arriba.',
                    'image' => '07_Padahastasana.png',
                    'order' => 7,
                    'min_time' => 3,
                    'opt_time' => 5,
                    'awareness_en' => 'Focus your attention on the Root Chakra (Muladhara), feeling grounded and stable.',
                    'awareness_es' => 'Enfoca tu atención en el Chakra Raíz (Muladhara), sintiéndote arraigado y estable.',
                ],
                
                [
                    //'id' => 11,
                    'type' => 'regular',
                    'name_en' => 'Padangusthasana',
                    'name_es' => 'Padangusthasana',
                    'description_en' => 'From hands and knees, lift the hips upward, forming an inverted V shape. Keep the heels pressing down.',
                    'description_es' => 'Desde la postura de manos y rodillas, eleva las caderas hacia arriba formando una “V” invertida. Mantén los talones presionando hacia el suelo.',
                    'image' => '08_Padangusthasana.png',
                    'order' => 8,
                    'min_time' => 3,
                    'opt_time' => 5,
                    'awareness_en' => 'Focus your attention on the Crown Chakra (Sahasrara), embracing pure awareness.',
                    'awareness_es' => 'Enfoca tu atención en el Chakra Corona (Sahasrara), abrazando la consciencia pura.',
                ],
                [
                    //'id' => 12,
                    'type' => 'regular',
                    'name_en' => 'Garudasana',
                    'name_es' => 'Garudasana',
                    'description_en' => 'Stand on your left leg and wrap the right leg around it. Cross the left arm under the right at the elbows and wrists. 
                    Bend slightly and balance, gazing at a fixed point on the horizon. 
                    Then repeat symmetrically on the other side.',
                    'description_es' => 'Ponte de pie sobre la pierna izquierda y cruza la derecha alrededor de ella. Cruza el brazo izquierdo por debajo del derecho a la altura de los codos y las muñecas. 
                    Flexiona ligeramente y mantén el equilibrio, mirando un punto fijo en el horizonte. 
                    Luego repite simétricamente del otro lado.',
                    'image' => '09_Garudasana.png',
                    'order' => 9,
                    'min_time' => 3,
                    'opt_time' => 6,
                    'awareness_en' => 'Focus your attention on the Third Eye Chakra (Ajna), allowing deep introspection.',
                    'awareness_es' => 'Enfoca tu atención en el Chakra del Tercer Ojo (Ajna), permitiendo una introspección profunda.',
                ],
                [
                    //'id' => 13,
                    'type' => 'regular',
                    'name_en' => 'Trikonasana',
                    'name_es' => 'Trikonasana',
                    'description_en' => 'Stand with your feet wide apart. Turn one foot outward and extend your arms sideways. 
                    Exhale and reach over the extended leg, placing your hand on your shin or the floor. Stretch the other arm up. 
                    Then repeat symmetrically on the other side.',
                    'description_es' => 'Colócate de pie con los pies bien separados. Gira un pie hacia fuera y extiende los brazos en cruz. 
                    Exhala y estírate hacia la pierna extendida, apoyando la mano en la espinilla o en el suelo. 
                    Eleva el otro brazo hacia arriba. Luego repite de forma simétrica al otro lado.',
                    'image' => '10_Trikonasana.png',
                    'order' => 10,
                    'min_time' => 5,
                    'opt_time' => 6,
                    'awareness_en' => 'Focus your attention on the Solar Plexus Chakra (Manipura), igniting personal power.',
                    'awareness_es' => 'Enfoca tu atención en el Chakra del Plexo Solar (Manipura), activando el poder personal.',
                ],
                [
                    //'id' => 14,
                    'type' => 'regular',
                    'name_en' => 'Ardha Chandrasana',
                    'name_es' => 'Ardha Chandrasana',
                    'description_en' => 'From Warrior II, straighten the front leg, reach forward, and lower your hand to your shin or the floor.',
                    'description_es' => 'Desde Guerrero II, estira la pierna delantera, inclínate hacia delante y baja la mano hasta la espinilla o el suelo.',
                    'image' => '11_Ardha Chandrasana.png',
                    'order' => 11,
                    'min_time' => 1,
                    'opt_time' => 2,
                    'awareness_en' => 'Focus your attention on the Sacral Chakra (Svadhisthana), releasing emotional tension and expanding creativity and sensuality.',
                    'awareness_es' => 'Enfoca tu atención en el Chakra Sacro (Svadhisthana), liberando tensión emocional y expandiendo creatividad y sensualidad.',
                ],
                [
                    //'id' => 15,
                    'type' => 'regular',
                    'name_en' => 'Uddiyana Bandha',
                    'name_es' => 'Uddiyana Bandha',
                    'description_en' => 'Stand or sit, exhale fully, and hold the breath out. Pull your abdomen inward and upward under the rib cage. 
                    Hold briefly, then release and inhale. Repeat several times.',
                    'description_es' => 'De pie o sentado, exhala completamente y retén el aire fuera. Lleva el abdomen hacia dentro y hacia arriba, bajo la caja torácica. 
                    Mantén unos segundos, luego suelta y vuelve a inhalar. Repite varias veces.',
                    'image' => '12_Uddiyana Bandha.png',
                    'order' => 12,
                    'min_time' => 3,
                    'opt_time' => 5,
                    'awareness_en' => 'Focus your attention on the Solar Plexus Chakra (Manipura), igniting personal power.',
                    'awareness_es' => 'Enfoca tu atención en el Chakra del Plexo Solar (Manipura), activando el poder personal.',
                ],
                [
                    //'id' => 16,
                    'type' => 'regular',
                    'name_en' => 'Nauli Kriya',
                    'name_es' => 'Nauli Kriya',
                    'description_en' => 'Start in Uddiyana Bandha. Contract and isolate the abdominal muscles to create a rolling motion. 
                    This practice requires control and training of the abdominal wall.',
                    'description_es' => 'Comienza desde Uddiyana Bandha. Contrae y aísla los músculos abdominales para generar un movimiento de rotación. 
                    Esta práctica requiere control y entrenamiento de la pared abdominal.',
                    'image' => '13_Nauli Kriya.png',
                    'order' => 13,
                    'min_time' => 3,
                    'opt_time' => 5,
                    'awareness_en' => 'Focus your attention on the Solar Plexus Chakra (Manipura), igniting personal power.',
                    'awareness_es' => 'Enfoca tu atención en el Chakra del Plexo Solar (Manipura), activando el poder personal.',
                ],
                [
                    //'id' => 17,
                    'type' => 'regular',
                    'name_en' => 'Prasarita Padatanasana',
                    'name_es' => 'Prasarita Padatanasana',
                    'description_en' => 'Stand with feet wide apart and hands on your hips. Inhale, then exhale and fold forward from the hips, placing your hands on the floor. 
                    Let your head hang down or rest it on the floor.',
                    'description_es' => 'De pie, con los pies bien separados y las manos en las caderas. Inhala, luego exhala e inclina el torso hacia delante desde las caderas, colocando las manos en el suelo. 
                    Deja que la cabeza cuelgue o apóyala en el suelo.',
                    'image' => '14_Prasarita Padatanasana.png',
                    'order' => 14,
                    'min_time' => 3,
                    'opt_time' => 5,
                    'awareness_en' => 'Focus your attention on the Crown Chakra (Sahasrara), embracing pure awareness.',
                    'awareness_es' => 'Enfoca tu atención en el Chakra Corona (Sahasrara), abrazando la consciencia pura.',
                ],
                [
                    //'id' => 18,
                    'type' => 'regular',
                    'name_en' => 'Prarthanasana',
                    'name_es' => 'Prarthanasana',
                    'description_en' => 'Stand tall with your feet together. Bring your palms together in front of your chest in prayer position. 
                    Close your eyes and focus on your heart area.',
                    'description_es' => 'Ponte de pie con los pies juntos. Junta las palmas de las manos frente al pecho en posición de oración. 
                    Cierra los ojos y enfoca tu atención en la zona del corazón.',
                    'image' => '15_Prarthanasana.png',
                    'order' => 15,
                    'min_time' => 3,
                    'opt_time' => 5,
                    'awareness_en' => 'Focus your attention on the Solar Plexus Chakra (Manipura), igniting personal power.',
                    'awareness_es' => 'Enfoca tu atención en el Chakra del Plexo Solar (Manipura), activando el poder personal.',
                ],
                [
                    //'id' => 19,
                    'type' => 'regular',
                    'name_en' => 'Bhujangasana',
                    'name_es' => 'Bhujangasana',
                    'description_en' => 'Lie on your belly with your hands under your shoulders. Inhale and lift your chest using your back muscles, keeping your elbows close to the body.',
                    'description_es' => 'Túmbate boca abajo con las manos bajo los hombros. Inhala y eleva el pecho usando los músculos de la espalda, manteniendo los codos pegados al cuerpo.',
                    'image' => '16_Bhujangasana.png',
                    'order' => 16,
                    'min_time' => 2,
                    'opt_time' => 4,
                    'awareness_en' => 'Focus your attention on the Heart Chakra (Anahata), promoting love and openness.',
                    'awareness_es' => 'Enfoca tu atención en el Chakra del Corazón (Anahata), promoviendo el amor y la apertura.',
                ],
                [
                    //'id' => 20,
                    'type' => 'regular',
                    'name_en' => 'Chakrasana',
                    'name_es' => 'Chakrasana',
                    'description_en' => 'Lie on your back, bend your knees and place your feet near your hips. 
                    Place your hands beside your ears with your fingers pointing toward your shoulders. 
                    Inhale and push through your hands and feet to lift your body into an arch.',
                    'description_es' => 'Túmbate boca arriba, flexiona las rodillas y coloca los pies cerca de las caderas. 
                    Coloca las manos al lado de las orejas con los dedos apuntando hacia los hombros. 
                    Inhala y empuja con las manos y los pies para elevar el cuerpo formando un arco.',
                    'image' => '17_Chakrasana.png',
                    'order' => 17,
                    'min_time' => 1,
                    'opt_time' => 2,
                    'awareness_en' => 'Focus your attention on the Heart (Anahata) and Throat Chakra (Vishuddha), promoting love, openness, and intuition.',
                    'awareness_es' => 'Enfoca tu atención en el Chakra del Corazón (Anahata) y en el de la Garganta (Vishuddha), promoviendo el amor, la apertura y la intuición.',
                ],
                [
                    //'id' => 21,
                    'type' => 'regular',
                    'name_en' => 'Badrasana',
                    'name_es' => 'Badrasana',
                    'description_en' => 'Sit on the floor, bring the soles of your feet together, and let your knees fall to the sides. Hold your feet with your hands. Keep your back straight and gently press your knees toward the floor.',
                    'description_es' => 'Siéntate en el suelo, junta las plantas de los pies y deja caer las rodillas hacia los lados. Sujeta los pies con las manos. Mantén la espalda recta y presiona suavemente las rodillas hacia el suelo.',
                    'image' => '18_Badrasana.png',
                    'order' => 18,
                    'min_time' => 3,
                    'opt_time' => 5,
                    'awareness_en' => 'Focus your attention on the Root Chakra (Muladhara), feeling grounded and stable.',
                    'awareness_es' => 'Enfoca tu atención en el Chakra Raíz (Muladhara), sintiéndote arraigado y estable.',
                ],
                [
                    //'id' => 22,
                    'type' => 'regular',
                    'name_en' => 'Sukhasana',
                    'name_es' => 'Sukhasana',
                    'description_en' => 'Sit cross-legged with your spine straight and hands resting on your knees. Relax your shoulders and close your eyes. Breathe naturally and remain still.',
                    'description_es' => 'Siéntate con las piernas cruzadas, la columna recta y las manos descansando sobre las rodillas. Relaja los hombros y cierra los ojos. Respira de forma natural y permanece inmóvil.',
                    'image' => '19_Sukhasana.png',
                    'order' => 19,
                    'min_time' => 3,
                    'opt_time' => 5,
                    'awareness_en' => 'Focus your attention on the Sacral Chakra (Svadhisthana), releasing emotional tension, expanding creativity and sensuality.',
                    'awareness_es' => 'Enfoca tu atención en el Chakra Sacro (Svadhisthana), liberando tensión emocional y expandiendo creatividad y sensualidad.',
                ],
                [
                    //'id' => 23,
                    'type' => 'regular',
                    'name_en' => 'Paschimottanasana',
                    'name_es' => 'Paschimottanasana',
                    'description_en' => 'Sit with your legs extended straight. Inhale, raise your arms, and lengthen your spine. 
                    Exhale and bend forward from the hips, reaching toward your feet. Keep your back as flat as possible.',
                    'description_es' => 'Siéntate con las piernas extendidas. Inhala, eleva los brazos y alarga la columna. 
                    Exhala e inclínate hacia delante desde las caderas, alcanzando los pies. Mantén la espalda lo más recta posible.',
                    'image' => '20_Paschimottanasana.png',
                    'order' => 20,
                    'min_time' => 3,
                    'opt_time' => 5,
                    'awareness_en' => 'Focus your attention on the Root Chakra (Muladhara), feeling grounded and stable.',
                    'awareness_es' => 'Enfoca tu atención en el Chakra Raíz (Muladhara), sintiéndote arraigado y estable.',
                ],
                [
                    //'id' => 24,
                    'type' => 'regular',
                    'name_en' => 'Ardha Matsyendrasana',
                    'name_es' => 'Ardha Matsyendrasana',
                    'description_en' => 'Sit with legs extended. Bend your right knee and place the foot outside the left thigh. 
                    Bend your left leg under your right hip. Twist to the right, placing your right hand behind you and your left elbow on the outside of your right knee. 
                    Look over your right shoulder.',
                    'description_es' => 'Siéntate con las piernas extendidas. Dobla la rodilla derecha y coloca el pie por fuera del muslo izquierdo. 
                    Flexiona la pierna izquierda bajo la cadera derecha. Gira el torso hacia la derecha, colocando la mano derecha detrás y el codo izquierdo por fuera de la rodilla derecha. 
                    Mira por encima del hombro derecho.',
                    'image' => '21_Ardha Matsyendrasana.png',
                    'order' => 21,
                    'min_time' => 5,
                    'opt_time' => 6,
                    'awareness_en' => 'Focus your attention on the Throat Chakra (Vishuddha), enhancing intuition, purity, and universal connection.',
                    'awareness_es' => 'Enfoca tu atención en el Chakra de la Garganta (Vishuddha), potenciando la intuición, la pureza y la conexión con el universo.',
                ],
                [
                    //'id' => 25,
                    'type' => 'regular',
                    'name_en' => 'Virasana',
                    'name_es' => 'Virasana',
                    'description_en' => 'Kneel on the floor with your knees together and feet slightly wider than your hips. 
                    Lower your hips between your heels and rest your hands on your thighs. 
                    Keep your spine straight and shoulders relaxed.',
                    'description_es' => 'Arrodíllate en el suelo con las rodillas juntas y los pies ligeramente más abiertos que las caderas. 
                    Lleva las caderas hacia el suelo entre los talones y apoya las manos sobre los muslos. 
                    Mantén la columna recta y los hombros relajados.',
                    'image' => '22_Virasana.png',
                    'order' => 22,
                    'min_time' => 3,
                    'opt_time' => 5,
                    'awareness_en' => 'Focus your attention on the Root Chakra (Muladhara), feeling grounded and stable.',
                    'awareness_es' => 'Enfoca tu atención en el Chakra Raíz (Muladhara), sintiéndote arraigado y estable.',
                ],
                [
                    //'id' => 26,
                    'type' => 'regular',
                    'name_en' => 'Supta Vajrasana',
                    'name_es' => 'Supta Vajrasana',
                    'description_en' => 'Start in Vajrasana (kneeling with buttocks on heels). Slowly lean back, placing your elbows on the floor, then your back. 
                    Lie down with arms beside your body and knees still folded under you.',
                    'description_es' => 'Comienza en Vajrasana (arrodillado con los glúteos sobre los talones). Inclínate hacia atrás lentamente, apoyando primero los codos y luego la espalda en el suelo. 
                    Recuéstate con los brazos junto al cuerpo y las rodillas aún dobladas bajo ti.',
                    'image' => '23_Supta Vajrasana.png',
                    'order' => 23,
                    'min_time' => 2,
                    'opt_time' => 4,
                    'awareness_en' => 'Focus your attention on the Solar Plexus Chakra (Manipura), igniting personal power.',
                    'awareness_es' => 'Enfoca tu atención en el Chakra del Plexo Solar (Manipura), activando el poder personal.',
                ],
                [
                    //'id' => 27,
                    'type' => 'regular',
                    'name_en' => 'Bhekasana',
                    'name_es' => 'Bhekasana',
                    'description_en' => 'Lie on your belly. Bend your knees and reach back with your hands to hold your feet. 
                    Press your feet down toward the floor beside your hips while lifting your chest and head upward.',
                    'description_es' => 'Túmbate boca abajo. Flexiona las rodillas y lleva las manos hacia atrás para sujetar los pies. 
                    Presiona los pies hacia el suelo junto a las caderas mientras elevas el pecho y la cabeza hacia arriba.',
                    'image' => '24_Bhekasana.png',
                    'order' => 24,
                    'min_time' => 3,
                    'opt_time' => 5,
                    'awareness_en' => 'Focus your attention on the Heart Chakra (Anahata), allowing energetic flow.',
                    'awareness_es' => 'Enfoca tu atención en el Chakra del Corazón (Anahata), permitiendo el flujo energético.',
                ],
                [
                    //'id' => 28,
                    'type' => 'regular',
                    'name_en' => 'Shalabasana',
                    'name_es' => 'Shalabasana',
                    'description_en' => 'Lie on your belly with your arms beside your body, palms facing down. 
                    Inhale and lift your legs, chest, and arms off the ground. 
                    Keep your legs straight and engage your back muscles.',
                    'description_es' => 'Túmbate boca abajo con los brazos junto al cuerpo, palmas hacia abajo. 
                    Inhala y eleva las piernas, el pecho y los brazos del suelo. 
                    Mantén las piernas rectas y activa los músculos de la espalda.',
                    'image' => '25_Shalabasana.png',
                    'order' => 25,
                    'min_time' => 3,
                    'opt_time' => 5,
                    'awareness_en' => 'Focus your attention on the Sacral Chakra (Svadhisthana), releasing emotional tension, expanding creativity and sensuality.',
                    'awareness_es' => 'Enfoca tu atención en el Chakra Sacro (Svadhisthana), liberando tensión emocional, expandiendo creatividad y sensualidad.',
                ],
                [
                    //'id' => 29,
                    'type' => 'regular',
                    'name_en' => 'Yoni Asana',
                    'name_es' => 'Yoni Asana',
                    'description_en' => 'Sit in a cross-legged position. Bring the soles of the feet together and pull them gently toward the groin. 
                    Form a diamond shape with the legs. Rest your hands on your knees or in your lap. 
                    Keep your spine straight and gaze softly forward or close your eyes.',
                    'description_es' => 'Siéntate con las piernas cruzadas. Junta las plantas de los pies y acércalas suavemente a la ingle. 
                    Forma una figura de diamante con las piernas. Descansa las manos sobre las rodillas o en el regazo. 
                    Mantén la columna recta y la mirada suave al frente o los ojos cerrados.',
                    'image' => '26_Yoni asana.png',
                    'order' => 26,
                    'min_time' => 3,
                    'opt_time' => 5,
                    'awareness_en' => 'Focus your attention on the Sacral Chakra (Svadhisthana), releasing emotional tension and expanding creativity and sensuality.',
                    'awareness_es' => 'Enfoca tu atención en el Chakra Sacro (Svadhisthana), liberando tensión emocional y expandiendo creatividad y sensualidad.',
                ],
                
                [
                    //'id' => 30,
                    'type' => 'regular',
                    'name_en' => 'Nabhi Asana',
                    'name_es' => 'Nabhi Asana',
                    'description_en' => 'Sit with your legs extended. Raise both legs together off the floor and lean back slightly, balancing on your sitting bones. 
                    Extend your arms forward, parallel to the floor. Engage your core and hold the pose.',
                    'description_es' => 'Siéntate con las piernas extendidas. Eleva ambas piernas juntas del suelo y reclínate ligeramente hacia atrás, equilibrándote sobre los isquiones. 
                    Extiende los brazos hacia delante, paralelos al suelo. Activa el abdomen y mantén la postura.',
                    'image' => '27_Nabhi asana.png',
                    'order' => 27,
                    'min_time' => 3,
                    'opt_time' => 5,
                    'awareness_en' => 'Focus your attention on the Solar Plexus Chakra (Manipura), igniting personal power.',
                    'awareness_es' => 'Enfoca tu atención en el Chakra del Plexo Solar (Manipura), activando el poder personal.',
                ],
                [
                    //'id' => 31,
                    'type' => 'regular',
                    'name_en' => 'Halasana',
                    'name_es' => 'Halasana',
                    'description_en' => 'Lie on your back. Lift your legs over your head, bringing your toes to touch the floor behind you. 
                    Keep your arms on the floor or support your back with your hands. Breathe slowly and keep your neck relaxed.',
                    'description_es' => 'Túmbate boca arriba. Eleva las piernas por encima de la cabeza hasta que los dedos de los pies toquen el suelo detrás de ti. 
                    Mantén los brazos en el suelo o sujeta la espalda con las manos. Respira despacio y relaja el cuello.',
                    'image' => '28_Halasana.png',
                    'order' => 28,
                    'min_time' => 3,
                    'opt_time' => 5,
                    'awareness_en' => 'Focus your attention on the Third Eye Chakra (Ajna), allowing deep introspection.',
                    'awareness_es' => 'Enfoca tu atención en el Chakra del Tercer Ojo (Ajna), permitiendo una introspección profunda.',
                ],
                [
                    //'id' => 32,
                    'type' => 'regular',
                    'name_en' => 'Karnapidasana',
                    'name_es' => 'Karnapidasana',
                    'description_en' => 'From Halasana, bend your knees and bring them down beside your head, pressing them toward your ears. 
                    Rest the knees on the floor if possible. Keep your arms extended or folded under your back.',
                    'description_es' => 'Desde Halasana, flexiona las rodillas y llévalas hacia los lados de la cabeza, presionándolas suavemente contra las orejas. 
                    Apóyalas en el suelo si es posible. Mantén los brazos extendidos o cruzados bajo la espalda.',
                    'image' => '29_Karnapidasana.png',
                    'order' => 29,
                    'min_time' => 3,
                    'opt_time' => 5,
                    'awareness_en' => 'Focus your attention on the Third Eye Chakra (Ajna), allowing deep introspection.',
                    'awareness_es' => 'Enfoca tu atención en el Chakra del Tercer Ojo (Ajna), permitiendo una introspección profunda.',
                ],
                [
                    //'id' => 33,
                    'type' => 'regular',
                    'name_en' => 'Janushirshasana',
                    'name_es' => 'Janushirshasana',
                    'description_en' => 'Sit with one leg extended and the other foot placed against the inner thigh. 
                    Inhale, lengthen your spine. Exhale and bend forward over the extended leg, reaching for your foot with both hands. 
                    Then switch sides and repeat.',
                    'description_es' => 'Siéntate con una pierna extendida y el otro pie apoyado contra el muslo interno. 
                    Inhala y alarga la columna. Exhala e inclínate hacia la pierna extendida, alcanzando el pie con ambas manos. 
                    Cambia de lado y repite.',
                    'image' => '30_Janushirshasana.png',
                    'order' => 30,
                    'min_time' => 5,
                    'opt_time' => 7,
                    'awareness_en' => 'Focus your attention on the Root Chakra (Muladhara), feeling grounded and stable.',
                    'awareness_es' => 'Enfoca tu atención en el Chakra Raíz (Muladhara), sintiéndote arraigado y estable.',
                ],
                [
                    //'id' => 34,
                    'type' => 'regular',
                    'name_en' => 'Supta Konasana',
                    'name_es' => 'Supta Konasana',
                    'description_en' => 'Lie on your back. Extend your legs upward to form a 90-degree angle. 
                    Open your legs sideways to about 45 degrees, keeping them straight. 
                    Rest your arms on the floor out to the sides and hold the posture with a relaxed neck and face.',
                    'description_es' => 'Túmbate boca arriba. Eleva las piernas formando un ángulo de 90 grados. 
                    Ábrelas hacia los lados unos 45 grados, manteniéndolas rectas. 
                    Extiende los brazos hacia los lados sobre el suelo y mantén la postura con el cuello y el rostro relajados.',
                    'image' => '31_Supta Konasana.png',
                    'order' => 31,
                    'min_time' => 3,
                    'opt_time' => 5,
                    'awareness_en' => 'Focus your attention on the Sacral Chakra (Svadhisthana), releasing emotional tension and expanding creativity and sensuality.',
                    'awareness_es' => 'Enfoca tu atención en el Chakra Sacro (Svadhisthana), liberando tensión emocional y expandiendo creatividad y sensualidad.',
                ],
                
                [
                    //'id' => 35,
                    'type' => 'regular',
                    'name_en' => 'Brahmacharyasana',
                    'name_es' => 'Brahmacharyasana',
                    'description_en' => 'Kneel on the floor and sit back with the spine straight and the feet slightly apart. 
                    Place your hands gently on your knees. Maintain a calm, meditative posture.',
                    'description_es' => 'Arrodíllate en el suelo y siéntate hacia atrás con la espalda recta y los pies ligeramente separados. 
                    Coloca las manos suavemente sobre las rodillas. Mantén una postura calmada y meditativa.',
                    'image' => '32_Brahmacharyasana.png',
                    'order' => 32,
                    'min_time' => 3,
                    'opt_time' => 5,
                    'awareness_en' => 'Focus your attention on the Third Eye Chakra (Ajna), allowing deep introspection.',
                    'awareness_es' => 'Enfoca tu atención en el Chakra del Tercer Ojo (Ajna), permitiendo una introspección profunda.',
                ],
                [
                    //'id' => 36,
                    'type' => 'regular',
                    'name_en' => 'Ustrasana',
                    'name_es' => 'Ustrasana',
                    'description_en' => 'Kneel with your knees hip-width apart. Place your hands on your lower back, arch your spine, and lift your chest. 
                    Then reach your hands back to hold your heels and drop your head gently backward, pushing your hips forward.',
                    'description_es' => 'Arrodíllate con las rodillas al ancho de las caderas. Coloca las manos en la parte baja de la espalda, arquea la columna y eleva el pecho. 
                    Luego lleva las manos hacia atrás para sujetar los talones y deja caer suavemente la cabeza hacia atrás, empujando las caderas hacia delante.',
                    'image' => '33_Ustrasana.png',
                    'order' => 33,
                    'min_time' => 4,
                    'opt_time' => 5,
                    'awareness_en' => 'Focus your attention on the Solar Plexus Chakra (Manipura), igniting personal power.',
                    'awareness_es' => 'Enfoca tu atención en el Chakra del Plexo Solar (Manipura), activando el poder personal.',
                ],
                [
                    //'id' => 37,
                    'type' => 'regular',
                    'name_en' => 'Sarvangasana',
                    'name_es' => 'Sarvangasana',
                    'description_en' => 'Lie on your back. Lift your legs, hips, and back off the floor, supporting your lower back with your hands. 
                    Keep your legs straight and your body aligned vertically. The weight should be on your shoulders, not your neck.',
                    'description_es' => 'Túmbate boca arriba. Eleva las piernas, las caderas y la espalda del suelo, sosteniendo la zona lumbar con las manos. 
                    Mantén las piernas rectas y el cuerpo alineado en vertical. El peso debe recaer sobre los hombros, no sobre el cuello.',
                    'image' => '34_Sarvangasana.png',
                    'order' => 34,
                    'min_time' => 3,
                    'opt_time' => 5,
                    'awareness_en' => 'Focus your attention on the Throat Chakra (Vishuddha), enhancing intuition, purity, and universal connection.',
                    'awareness_es' => 'Enfoca tu atención en el Chakra de la Garganta (Vishuddha), potenciando la intuición, la pureza y la conexión con el universo.',
                ],
                [
                    //'id' => 38,
                    'type' => 'regular',
                    'name_en' => 'Setu Bandhasana',
                    'name_es' => 'Setu Bandhasana',
                    'description_en' => 'Lie on your back, bend your knees, and place your feet hip-width apart. 
                    Press into your feet to lift your hips. Interlace your hands under your back or hold your ankles.',
                    'description_es' => 'Túmbate boca arriba, flexiona las rodillas y coloca los pies al ancho de las caderas. 
                    Presiona con los pies para elevar las caderas. Entrelaza las manos bajo la espalda o sujeta los tobillos.',
                    'image' => '35_Setu Bandhasana.png',
                    'order' => 35,
                    'min_time' => 2,
                    'opt_time' => 3,
                    'awareness_en' => 'Focus your attention on the Solar Plexus (Manipura) and Throat Chakra (Vishuddha), igniting personal power, intuition, purity, and universal connection.',
                    'awareness_es' => 'Enfoca tu atención en el Chakra del Plexo Solar (Manipura) y el Chakra de la Garganta (Vishuddha), activando poder personal, intuición, pureza y conexión con el universo.',
                ],
                [
                    //'id' => 39,
                    'type' => 'regular',
                    'name_en' => 'Eka Pada Salamba Sarvangasana',
                    'name_es' => 'Eka Pada Salamba Sarvangasana',
                    'description_en' => 'From Shoulder Stand (Sarvangasana), lower one leg toward the floor while keeping the other leg vertical. 
                    Support your lower back with your hands and maintain balance and alignment.',
                    'description_es' => 'Desde la postura sobre los hombros (Sarvangasana), baja una pierna hacia el suelo mientras mantienes la otra en posición vertical. 
                    Sujeta la zona lumbar con las manos y mantén el equilibrio y la alineación.',
                    'image' => '36_Eka Pada Salamba Sarvangasana.png',
                    'order' => 36,
                    'min_time' => 5,
                    'opt_time' => 6,
                    'awareness_en' => 'Focus your attention on the Third Eye (Ajna) and Throat Chakra (Vishuddha), allowing deep introspection, intuition, purity, and universal connection.',
                    'awareness_es' => 'Enfoca tu atención en el Chakra del Tercer Ojo (Ajna) y el Chakra de la Garganta (Vishuddha), permitiendo introspección profunda, intuición, pureza y conexión con el universo.',
                ],
                [
                    //'id' => 40,
                    'type' => 'regular',
                    'name_en' => 'Shashasana',
                    'name_es' => 'Shashasana',
                    'description_en' => 'Sit on your heels, then bend forward and rest your forehead on the floor. 
                    Extend your arms along your back, with hands reaching toward the feet.',
                    'description_es' => 'Siéntate sobre los talones, inclínate hacia delante y apoya la frente en el suelo. 
                    Extiende los brazos a lo largo de la espalda, con las manos apuntando hacia los pies.',
                    'image' => '37_Shashasana.png',
                    'order' => 37,
                    'min_time' => 3,
                    'opt_time' => 5,
                    'awareness_en' => 'Focus your attention on the Root (Muladhara) and Crown Chakra (Sahasrara), feeling grounded and stable while embracing pure awareness.',
                    'awareness_es' => 'Enfoca tu atención en el Chakra Raíz (Muladhara) y el Chakra Corona (Sahasrara), sintiéndote arraigado y estable mientras abrazas la consciencia pura.',
                ],
                [
                    //'id' => 41,
                    'type' => 'regular',
                    'name_en' => 'Vajrasana',
                    'name_es' => 'Vajrasana',
                    'description_en' => 'Kneel on the floor and sit back on your heels with your spine straight. 
                    Place your hands between your abdomen and thighs, with thumbs and index fingers together.',
                    'description_es' => 'Arrodíllate en el suelo y siéntate sobre los talones con la espalda recta. 
                    Coloca las manos entre el abdomen y los muslos, uniendo pulgares e índices.',
                    'image' => '38_Vajrasana.png',
                    'order' => 38,
                    'min_time' => 3,
                    'opt_time' => 5,
                    'awareness_en' => 'Focus your attention on the Third Eye (Ajna) and Heart Chakra (Anahata), allowing deep awareness and promoting love and openness.',
                    'awareness_es' => 'Enfoca tu atención en el Tercer Ojo (Ajna) y el Chakra del Corazón (Anahata), permitiendo una conciencia profunda y promoviendo el amor y la apertura.',
                ],
                [
                    //'id' => 42,
                    'type' => 'regular',
                    'name_en' => 'Gomukhasana',
                    'name_es' => 'Gomukhasana',
                    'description_en' => 'Kneel on the floor and sit back on your heels with your spine straight. 
                    Reach one arm over the shoulder and the other behind your back, clasping your hands. 
                    Switch arms and repeat on the other side.',
                    'description_es' => 'Arrodíllate en el suelo y siéntate sobre los talones con la espalda recta. 
                    Lleva un brazo por encima del hombro y el otro por detrás de la espalda, uniendo las manos. 
                    Cambia de brazos y repite del otro lado.',
                    'image' => '39_Gomukhasana.png',
                    'order' => 39,
                    'min_time' => 5,
                    'opt_time' => 7,
                    'awareness_en' => 'Focus your attention on the Third Eye (Ajna) and Heart Chakra (Anahata), allowing deep awareness and promoting love and openness.',
                    'awareness_es' => 'Enfoca tu atención en el Tercer Ojo (Ajna) y el Chakra del Corazón (Anahata), permitiendo una conciencia profunda y promoviendo el amor y la apertura.',
                ],
                [
                    //'id' => 43,
                    'type' => 'regular',
                    'name_en' => 'Utthita Balasana',
                    'name_es' => 'Utthita Balasana',
                    'description_en' => 'Kneel on the floor, sit back on your heels, and stretch your arms forward on the mat. 
                    Rest your forehead on the floor and relax your whole body.',
                    'description_es' => 'Arrodíllate en el suelo, siéntate sobre los talones y estira los brazos hacia adelante en la esterilla. 
                    Apoya la frente en el suelo y relaja todo el cuerpo.',
                    'image' => '40_Utthita Balasana.png',
                    'order' => 40,
                    'min_time' => 3,
                    'opt_time' => 6,
                    'awareness_en' => 'Focus your attention on the Heart Chakra (Anahata), promoting love and openness.',
                    'awareness_es' => 'Enfoca tu atención en el Chakra del Corazón (Anahata), promoviendo el amor y la apertura.',
                ],
                [
                    //'id' => 44,
                    'type' => 'regular',
                    'name_en' => 'Padmasana',
                    'name_es' => 'Padmasana',
                    'description_en' => 'Sit with legs crossed, placing each foot on the opposite thigh. 
                    Keep your spine tall and your hands resting on your knees.',
                    'description_es' => 'Siéntate con las piernas cruzadas, colocando cada pie sobre el muslo contrario. 
                    Mantén la columna recta y las manos descansando sobre las rodillas.',
                    'image' => '41_Padmasana.png',
                    'order' => 41,
                    'min_time' => 3,
                    'opt_time' => 5,
                    'awareness_en' => 'Focus your attention on the Third Eye (Ajna), allowing deep awareness.',
                    'awareness_es' => 'Enfoca tu atención en el Tercer Ojo (Ajna), permitiendo una conciencia profunda.',
                ],
                [
                    //'id' => 45,
                    'type' => 'regular',
                    'name_en' => 'Ardha Shirshasana',
                    'name_es' => 'Ardha Shirshasana',
                    'description_en' => 'From a kneeling position, place your forearms on the ground with your hands interlocked. 
                    Place the crown of your head on the floor, lift your knees, walk your feet in, and raise your legs halfway or one at a time.',
                    'description_es' => 'Desde una posición arrodillada, coloca los antebrazos en el suelo con las manos entrelazadas. 
                    Coloca la coronilla sobre el suelo, eleva las rodillas, acerca los pies y levanta las piernas hasta la mitad o una a la vez.',
                    'image' => '42_Ardha Shirshasana.png',
                    'order' => 42,
                    'min_time' => 2,
                    'opt_time' => 3,
                    'awareness_en' => 'Focus your attention on the Crown Chakra (Sahasrara), embracing pure awareness and spirituality.',
                    'awareness_es' => 'Enfoca tu atención en el Chakra Corona (Sahasrara), abrazando la consciencia pura y la espiritualidad.',
                ],
                [
                    //'id' => 46,
                    'type' => 'regular',
                    'name_en' => 'Shirshasana',
                    'name_es' => 'Shirshasana',
                    'description_en' => 'Interlock your fingers and place your forearms on the floor. Rest the crown of your head in your hands, lift your legs up with control, and balance vertically.',
                    'description_es' => 'Entrecruza los dedos y coloca los antebrazos en el suelo. Reposa la coronilla en tus manos, eleva las piernas con control y mantén el equilibrio en posición vertical.',
                    'image' => '43_Shirshasana.png',
                    'order' => 43,
                    'min_time' => 3,
                    'opt_time' => 5,
                    'awareness_en' => 'Focus your attention on the Crown Chakra (Sahasrara), embracing pure awareness and spirituality.',
                    'awareness_es' => 'Enfoca tu atención en el Chakra Corona (Sahasrara), abrazando la consciencia pura y la espiritualidad.',
                ],
                [
                    //'id' => 47,
                    'type' => 'regular',
                    'name_en' => 'Siddhasana',
                    'name_es' => 'Siddhasana',
                    'description_en' => 'Sit with one heel pressed to the perineum and the other foot placed in front. 
                    Keep your spine straight, hands on your knees, and eyes closed.',
                    'description_es' => 'Siéntate con un talón presionado contra el periné y el otro pie colocado al frente. 
                    Mantén la columna recta, las manos sobre las rodillas y los ojos cerrados.',
                    'image' => '44_Siddhasana.png',
                    'order' => 44,
                    'min_time' => 3,
                    'opt_time' => 5,
                    'awareness_en' => 'Focus your attention on the Crown (Sahasrara), Third Eye (Ajna), and Root Chakra (Muladhara), feeling grounded and stable while allowing deep awareness and spirituality.',
                    'awareness_es' => 'Enfoca tu atención en el Chakra Corona (Sahasrara), el Tercer Ojo (Ajna) y el Chakra Raíz (Muladhara), sintiéndote arraigado y estable, permitiendo una conciencia profunda y espiritualidad.',
                ],
                


            ]);
    }
}
