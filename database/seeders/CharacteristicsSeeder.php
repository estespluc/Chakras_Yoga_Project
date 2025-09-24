<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class CharacteristicsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $characteristics = [

            // Chakra Raíz (Muladhara)
                // Balanced (psychological)
            ['description_es' => 'Me siento seguro y protegido en mi entorno.', 'description_en' => 'I feel safe and protected in my environment.', 'chakra_state' => 'balanced', 'type' => 'psychological'],
            ['description_es' => 'Tengo una base estable en mi vida.', 'description_en' => 'I have a stable foundation in my life.', 'chakra_state' => 'balanced', 'type' => 'psychological'],
            ['description_es' => 'Confío en el proceso de la vida.', 'description_en' => 'I trust the process of life.', 'chakra_state' => 'balanced', 'type' => 'psychological'],
            ['description_es' => 'Mi cuerpo está lleno de energía vital.', 'description_en' => 'My body is full of vital energy.', 'chakra_state' => 'balanced', 'type' => 'psychological'],
            ['description_es' => 'Disfruto de estar presente en el momento.', 'description_en' => 'I enjoy being present in the moment.', 'chakra_state' => 'balanced', 'type' => 'psychological'],

                // Unbalanced (psychological)
            ['description_es' => 'Me siento desconectado de mi cuerpo físico.', 'description_en' => 'I feel disconnected from my physical body.', 'chakra_state' => 'unbalanced', 'type' => 'psychological'],
            ['description_es' => 'Tengo miedo constante sobre el futuro.', 'description_en' => 'I have constant fear about the future.', 'chakra_state' => 'unbalanced', 'type' => 'psychological'],
            ['description_es' => 'Siento inestabilidad en mi vida.', 'description_en' => 'I feel instability in my life.', 'chakra_state' => 'unbalanced', 'type' => 'psychological'],
            ['description_es' => 'Me cuesta confiar en los demás.', 'description_en' => 'I find it hard to trust others.', 'chakra_state' => 'unbalanced', 'type' => 'psychological'],
            ['description_es' => 'Evito tomar decisiones por inseguridad.', 'description_en' => 'I avoid making decisions due to insecurity.', 'chakra_state' => 'unbalanced', 'type' => 'psychological'],

                // Unbalanced (physical)
            ['description_es' => 'Problemas con los pies, piernas o huesos.', 'description_en' => 'Issues with your feet, legs, bones.', 'chakra_state' => 'unbalanced', 'type' => 'physical'],
            ['description_es' => 'Problemas con el intestino grueso.', 'description_en' => 'Issues with your large intestines.', 'chakra_state' => 'unbalanced', 'type' => 'physical'],
            ['description_es' => 'Trastornos alimenticios.', 'description_en' => 'Eating disorders.', 'chakra_state' => 'unbalanced', 'type' => 'physical'],
            ['description_es' => 'Dolor lumbar o ciática.', 'description_en' => 'Low back pain, sciatica.', 'chakra_state' => 'unbalanced', 'type' => 'physical'],
            ['description_es' => 'Várices.', 'description_en' => 'Varicose veins.', 'chakra_state' => 'unbalanced', 'type' => 'physical'],

            // Chakra Sacro (Svadhisthana)
                // Balanced
            ['description_es' => 'Disfruto de mi creatividad y placer.', 'description_en' => 'I enjoy my creativity and pleasure.', 'chakra_state' => 'balanced', 'type' => 'psychological'],
            ['description_es' => 'Me siento emocionalmente equilibrado.', 'description_en' => 'I feel emotionally balanced.', 'chakra_state' => 'balanced', 'type' => 'psychological'],
            ['description_es' => 'Tengo relaciones sanas y amorosas.', 'description_en' => 'I have healthy and loving relationships.', 'chakra_state' => 'balanced', 'type' => 'psychological'],
            ['description_es' => 'Acepto el cambio como parte natural de la vida.', 'description_en' => 'I accept change as a natural part of life.', 'chakra_state' => 'balanced', 'type' => 'psychological'],
            ['description_es' => 'Estoy abierto a la intimidad.', 'description_en' => 'I am open to intimacy.', 'chakra_state' => 'balanced', 'type' => 'psychological'],

                // Unbalanced
            ['description_es' => 'Reprimo mis emociones o las exagero.', 'description_en' => 'I repress or exaggerate my emotions.', 'chakra_state' => 'unbalanced', 'type' => 'psychological'],
            ['description_es' => 'Me cuesta disfrutar del placer.', 'description_en' => 'I find it hard to enjoy pleasure.', 'chakra_state' => 'unbalanced', 'type' => 'psychological'],
            ['description_es' => 'Tengo miedo al rechazo o abandono.', 'description_en' => 'I fear rejection or abandonment.', 'chakra_state' => 'unbalanced', 'type' => 'psychological'],
            ['description_es' => 'Siento culpa por mis deseos.', 'description_en' => 'I feel guilty for my desires.', 'chakra_state' => 'unbalanced', 'type' => 'psychological'],
            ['description_es' => 'Me siento desconectado emocionalmente.', 'description_en' => 'I feel emotionally disconnected.', 'chakra_state' => 'unbalanced', 'type' => 'psychological'],

                // Unbalanced (physical)
            ['description_es' => 'Problemas en el sistema reproductivo y urinario.', 'description_en' => 'Issues with reproductive and urinary systems.', 'chakra_state' => 'unbalanced', 'type' => 'physical'],
            ['description_es' => 'Dolor lumbar.', 'description_en' => 'Low back pain.', 'chakra_state' => 'unbalanced', 'type' => 'physical'],
            ['description_es' => 'Dolor pélvico o en las rodillas.', 'description_en' => 'Pelvic or/and knee trouble.', 'chakra_state' => 'unbalanced', 'type' => 'physical'],
            ['description_es' => 'Disfunciones sexuales.', 'description_en' => 'Sexual dysfunctions.', 'chakra_state' => 'unbalanced', 'type' => 'physical'],
            ['description_es' => 'Dificultades menstruales.', 'description_en' => 'Menstrual difficulties.', 'chakra_state' => 'unbalanced', 'type' => 'physical'],


            // Chakra del Plexo Solar (Manipura)
                // Balanced
            ['description_es' => 'Tengo confianza en mis decisiones.', 'description_en' => 'I have confidence in my decisions.', 'chakra_state' => 'balanced', 'type' => 'psychological'],
            ['description_es' => 'Actúo con propósito y claridad.', 'description_en' => 'I act with purpose and clarity.', 'chakra_state' => 'balanced', 'type' => 'psychological'],
            ['description_es' => 'Me siento motivado para alcanzar mis metas.', 'description_en' => 'I feel motivated to achieve my goals.', 'chakra_state' => 'balanced', 'type' => 'psychological'],
            ['description_es' => 'Respeto mi poder personal.', 'description_en' => 'I respect my personal power.', 'chakra_state' => 'balanced', 'type' => 'psychological'],
            ['description_es' => 'Soy proactivo en mi vida diaria.', 'description_en' => 'I am proactive in my daily life.', 'chakra_state' => 'balanced', 'type' => 'psychological'],

                // Unbalanced
            ['description_es' => 'Dudo de mis capacidades constantemente.', 'description_en' => 'I constantly doubt my abilities.', 'chakra_state' => 'unbalanced', 'type' => 'psychological'],
            ['description_es' => 'Siento que no tengo control sobre mi vida.', 'description_en' => 'I feel I have no control over my life.', 'chakra_state' => 'unbalanced', 'type' => 'psychological'],
            ['description_es' => 'Evito enfrentar desafíos por miedo al fracaso.', 'description_en' => 'I avoid challenges due to fear of failure.', 'chakra_state' => 'unbalanced', 'type' => 'psychological'],
            ['description_es' => 'Me cuesta establecer límites.', 'description_en' => 'I struggle to set boundaries.', 'chakra_state' => 'unbalanced', 'type' => 'psychological'],
            ['description_es' => 'Tengo baja autoestima.', 'description_en' => 'I have low self-esteem.', 'chakra_state' => 'unbalanced', 'type' => 'psychological'],

                // Unbalanced (physical)
            ['description_es' => 'Artritis.', 'description_en' => 'Arthritis.', 'chakra_state' => 'unbalanced', 'type' => 'physical'],
            ['description_es' => 'Diabetes.', 'description_en' => 'Diabetes.', 'chakra_state' => 'unbalanced', 'type' => 'physical'],
            ['description_es' => 'Problemas en el hígado y colon.', 'description_en' => 'Liver and colon issues.', 'chakra_state' => 'unbalanced', 'type' => 'physical'],
            ['description_es' => 'Indigestión.', 'description_en' => 'Indigestion.', 'chakra_state' => 'unbalanced', 'type' => 'physical'],
            ['description_es' => 'Debilidad o fatiga.', 'description_en' => 'Weak or tired.', 'chakra_state' => 'unbalanced', 'type' => 'physical'],
            ['description_es' => 'Trastornos alimenticios.', 'description_en' => 'Eating disorders.', 'chakra_state' => 'unbalanced', 'type' => 'physical'],

            // Chakra del Corazón (Anahata)
                // Balanced
            ['description_es' => 'Expreso amor de manera libre y sincera.', 'description_en' => 'I express love freely and sincerely.', 'chakra_state' => 'balanced', 'type' => 'psychological'],
            ['description_es' => 'Siento compasión por mí y por los demás.', 'description_en' => 'I feel compassion for myself and others.', 'chakra_state' => 'balanced', 'type' => 'psychological'],
            ['description_es' => 'Mantengo relaciones afectivas equilibradas.', 'description_en' => 'I maintain balanced emotional relationships.', 'chakra_state' => 'balanced', 'type' => 'psychological'],
            ['description_es' => 'Perdono con facilidad.', 'description_en' => 'I forgive easily.', 'chakra_state' => 'balanced', 'type' => 'psychological'],
            ['description_es' => 'Vivo con empatía y gratitud.', 'description_en' => 'I live with empathy and gratitude.', 'chakra_state' => 'balanced', 'type' => 'psychological'],

                // Unbalanced
            ['description_es' => 'Me cuesta confiar en el amor.', 'description_en' => 'I struggle to trust love.', 'chakra_state' => 'unbalanced', 'type' => 'psychological'],
            ['description_es' => 'Me siento herido emocionalmente con frecuencia.', 'description_en' => 'I often feel emotionally hurt.', 'chakra_state' => 'unbalanced', 'type' => 'psychological'],
            ['description_es' => 'Siento rencor o resentimiento hacia otros.', 'description_en' => 'I hold resentment toward others.', 'chakra_state' => 'unbalanced', 'type' => 'psychological'],
            ['description_es' => 'Tengo miedo a la vulnerabilidad.', 'description_en' => 'I fear vulnerability.', 'chakra_state' => 'unbalanced', 'type' => 'psychological'],
            ['description_es' => 'Me cierro emocionalmente para protegerme.', 'description_en' => 'I close off emotionally to protect myself.', 'chakra_state' => 'unbalanced', 'type' => 'psychological'],

                // Unbalanced (physical)
            ['description_es' => 'Problemas cardíacos.', 'description_en' => 'Heart problems.', 'chakra_state' => 'unbalanced', 'type' => 'physical'],
            ['description_es' => 'Dolores en el pecho y palpitaciones.', 'description_en' => 'Chest pains and palpitations.', 'chakra_state' => 'unbalanced', 'type' => 'physical'],
            ['description_es' => 'Asma, alergias.', 'description_en' => 'Asthma, allergies.', 'chakra_state' => 'unbalanced', 'type' => 'physical'],
            ['description_es' => 'Problemas respiratorios.', 'description_en' => 'Breathing issues.', 'chakra_state' => 'unbalanced', 'type' => 'physical'],
            ['description_es' => 'Falta de aliento.', 'description_en' => 'Shortness of breath.', 'chakra_state' => 'unbalanced', 'type' => 'physical'],
            ['description_es' => 'Problemas pulmonares y mamarios.', 'description_en' => 'Lung and breast issues.', 'chakra_state' => 'unbalanced', 'type' => 'physical'],
            ['description_es' => 'Dolor en la parte alta de la espalda.', 'description_en' => 'Upper back pain.', 'chakra_state' => 'unbalanced', 'type' => 'physical'],
            ['description_es' => 'Ansiedad y depresión.', 'description_en' => 'Anxiety and depression.', 'chakra_state' => 'unbalanced', 'type' => 'physical'],

            // Chakra de la Garganta (Vishuddha)
                // Balanced
            ['description_es' => 'Me expreso con claridad y sinceridad.', 'description_en' => 'I express myself clearly and sincerely.', 'chakra_state' => 'balanced', 'type' => 'psychological'],
            ['description_es' => 'Escucho activamente a los demás.', 'description_en' => 'I actively listen to others.', 'chakra_state' => 'balanced', 'type' => 'psychological'],
            ['description_es' => 'Comunico mis necesidades con respeto.', 'description_en' => 'I communicate my needs respectfully.', 'chakra_state' => 'balanced', 'type' => 'psychological'],
            ['description_es' => 'Mi creatividad fluye a través de mis palabras.', 'description_en' => 'My creativity flows through my words.', 'chakra_state' => 'balanced', 'type' => 'psychological'],
            ['description_es' => 'Confío en mi voz interior.', 'description_en' => 'I trust my inner voice.', 'chakra_state' => 'balanced', 'type' => 'psychological'],

                // Unbalanced
            ['description_es' => 'Me cuesta hablar en público o expresar mis ideas.', 'description_en' => 'I struggle to speak in public or express ideas.', 'chakra_state' => 'unbalanced', 'type' => 'psychological'],
            ['description_es' => 'Siento que no me escuchan.', 'description_en' => 'I feel unheard.', 'chakra_state' => 'unbalanced', 'type' => 'psychological'],
            ['description_es' => 'Suelo mentir o callar por miedo.', 'description_en' => 'I lie or stay silent out of fear.', 'chakra_state' => 'unbalanced', 'type' => 'psychological'],
            ['description_es' => 'Temo decir lo que realmente pienso.', 'description_en' => 'I fear saying what I really think.', 'chakra_state' => 'unbalanced', 'type' => 'psychological'],
            ['description_es' => 'Evito confrontaciones necesarias.', 'description_en' => 'I avoid necessary confrontations.', 'chakra_state' => 'unbalanced', 'type' => 'psychological'],

                // Unbalanced (physical)
            ['description_es' => 'Dolor de garganta.', 'description_en' => 'Sore throat.', 'chakra_state' => 'unbalanced', 'type' => 'physical'],
            ['description_es' => 'Laringitis.', 'description_en' => 'Laryngitis.', 'chakra_state' => 'unbalanced', 'type' => 'physical'],
            ['description_es' => 'Llagas bucales.', 'description_en' => 'Mouth ulcers.', 'chakra_state' => 'unbalanced', 'type' => 'physical'],
            ['description_es' => 'Trastornos de la mandíbula (ATM).', 'description_en' => 'TMJ disorders.', 'chakra_state' => 'unbalanced', 'type' => 'physical'],
            ['description_es' => 'Dificultad para tragar.', 'description_en' => 'Difficulty swallowing.', 'chakra_state' => 'unbalanced', 'type' => 'physical'],
            ['description_es' => 'Voz ronca o tensa.', 'description_en' => 'Strained and hoarse voice.', 'chakra_state' => 'unbalanced', 'type' => 'physical'],
            ['description_es' => 'Dolor en el cuello.', 'description_en' => 'Neck pain.', 'chakra_state' => 'unbalanced', 'type' => 'physical'],
            ['description_es' => 'Problemas en los hombros.', 'description_en' => 'Shoulder issues.', 'chakra_state' => 'unbalanced', 'type' => 'physical'],

            // Chakra del Tercer Ojo (Ajna)
                //Balanced (psychological)
            ['description_es' => 'Tengo una mente clara y enfocada.', 'description_en' => 'I have a clear and focused mind.', 'chakra_state' => 'balanced', 'type' => 'psychological'],
            ['description_es' => 'Confío en mi intuición.', 'description_en' => 'I trust my intuition.', 'chakra_state' => 'balanced', 'type' => 'psychological'],
            ['description_es' => 'Veo la vida con sabiduría y comprensión.', 'description_en' => 'I see life with wisdom and understanding.', 'chakra_state' => 'balanced', 'type' => 'psychological'],
            ['description_es' => 'Me conecto fácilmente con mi sabiduría interior.', 'description_en' => 'I easily connect with my inner wisdom.', 'chakra_state' => 'balanced', 'type' => 'psychological'],
            ['description_es' => 'Tengo una fuerte visión interior y claridad.', 'description_en' => 'I have strong inner vision and clarity.', 'chakra_state' => 'balanced', 'type' => 'psychological'],
                    
                //Unbalanced (psychological)
            ['description_es' => 'Me siento confundido y con pensamientos nublados.', 'description_en' => 'I feel confused and mentally foggy.', 'chakra_state' => 'unbalanced', 'type' => 'psychological'],
            ['description_es' => 'Me cuesta conectar con mi intuición.', 'description_en' => 'I struggle to connect with my intuition.', 'chakra_state' => 'unbalanced', 'type' => 'psychological'],
            ['description_es' => 'Me siento desconectado de la realidad.', 'description_en' => 'I feel disconnected from reality.', 'chakra_state' => 'unbalanced', 'type' => 'psychological'],
            ['description_es' => 'Tengo pensamientos obsesivos o ansiedad mental.', 'description_en' => 'I have obsessive thoughts or mental anxiety.', 'chakra_state' => 'unbalanced', 'type' => 'psychological'],
            ['description_es' => 'Tengo dificultad para visualizar o imaginar.', 'description_en' => 'I have difficulty visualizing or imagining.', 'chakra_state' => 'unbalanced', 'type' => 'psychological'],

                // Unbalanced (physical)
            ['description_es' => 'Problemas de visión.', 'description_en' => 'Vision problems.', 'chakra_state' => 'unbalanced', 'type' => 'physical'],
            ['description_es' => 'Problemas de audición.', 'description_en' => 'Hearing problems.', 'chakra_state' => 'unbalanced', 'type' => 'physical'],
            ['description_es' => 'Problemas cerebrales o neurológicos.', 'description_en' => 'Brain and neuro issues.', 'chakra_state' => 'unbalanced', 'type' => 'physical'],
            ['description_es' => 'Convulsiones o dolores de cabeza.', 'description_en' => 'Seizures and headaches.', 'chakra_state' => 'unbalanced', 'type' => 'physical'],
            ['description_es' => 'Delirios y alucinaciones.', 'description_en' => 'Delusions and hallucinations.', 'chakra_state' => 'unbalanced', 'type' => 'physical'],

            // Chakra Corona (Sahasrara)
                // Balanced (psychological)
            ['description_es' => 'Me siento en paz y conectado con lo divino.', 'description_en' => 'I feel at peace and connected to the divine.', 'chakra_state' => 'balanced', 'type' => 'psychological'],
            ['description_es' => 'Confío en el flujo de la vida.', 'description_en' => 'I trust the flow of life.', 'chakra_state' => 'balanced', 'type' => 'psychological'],
            ['description_es' => 'Experimento unidad con todo lo que existe.', 'description_en' => 'I experience unity with all that exists.', 'chakra_state' => 'balanced', 'type' => 'psychological'],
            ['description_es' => 'Tengo un sentido de propósito elevado.', 'description_en' => 'I have a deep sense of higher purpose.', 'chakra_state' => 'balanced', 'type' => 'psychological'],
            ['description_es' => 'Vivo con conciencia espiritual.', 'description_en' => 'I live with spiritual awareness.', 'chakra_state' => 'balanced', 'type' => 'psychological'],

                // Unbalanced (psychological)
            ['description_es' => 'Me siento desconectado del mundo o sin propósito.', 'description_en' => 'I feel disconnected from the world or without purpose.', 'chakra_state' => 'unbalanced', 'type' => 'psychological'],
            ['description_es' => 'Siento apatía o falta de sentido.', 'description_en' => 'I feel apathetic or lacking meaning.', 'chakra_state' => 'unbalanced', 'type' => 'psychological'],
            ['description_es' => 'Me siento solo incluso en compañía.', 'description_en' => 'I feel alone even when I\'m with others.', 'chakra_state' => 'unbalanced', 'type' => 'psychological'],
            ['description_es' => 'Me cuesta confiar en algo superior a mí.', 'description_en' => 'I struggle to trust in something greater than myself.', 'chakra_state' => 'unbalanced', 'type' => 'psychological'],
            ['description_es' => 'Siento vacío existencial.', 'description_en' => 'I feel an existential emptiness.', 'chakra_state' => 'unbalanced', 'type' => 'psychological'],

                // Unbalanced (physical)
            ['description_es' => 'Migrañas.', 'description_en' => 'Migraines.', 'chakra_state' => 'unbalanced', 'type' => 'physical'],
            ['description_es' => 'Amnesia.', 'description_en' => 'Amnesia.', 'chakra_state' => 'unbalanced', 'type' => 'physical'],
            ['description_es' => 'Baja energía.', 'description_en' => 'Low energy.', 'chakra_state' => 'unbalanced', 'type' => 'physical'],
            ['description_es' => 'Delirios cognitivos.', 'description_en' => 'Cognitive delusions.', 'chakra_state' => 'unbalanced', 'type' => 'physical'],
            ['description_es' => 'Sensibilidad a la luz y al sonido.', 'description_en' => 'Sensitivity to light and sounds.', 'chakra_state' => 'unbalanced', 'type' => 'physical'],




        
        ];

        DB::table('characteristics')->insert($characteristics);
    }
}