 @php
        $translations = [
            'save_survey_tittle' => __('custom::js.save_survey_tittle'),
            'survey_text'        => __('custom::js.survey_text'),
            'confirm_save'       => __('custom::js.confirm_save'),
            'cancel_send'        => __('custom::js.cancel_send'),
            'cancel_save'        => __('custom::js.cancel_save'),
            'survey_error_required' =>  __('custom::js.survey_error'),
            'SaveSurvey' => __('custom::js.SaveSurvey'),
            'confirm_delete_plan' => __('custom::js.confirm_delete_plan'),
            'yes_delete' => __('custom::js.yes_delete'),
            'cancel' => __('custom::js.cancel'),
            'deleted_success' => __('custom::js.deleted_success'),
            'confirm_completed_title' => __('custom::js.confirm_completed_title'),
            'confirm_completed_text' => __('custom::js.confirm_completed_text'),
            'yes_save' => __('custom::js.yes_save'),
            'completed' => __('custom::js.completed'),
            'confirm_delete_user' => __('custom::js.confirm_delete_user'),

        ];

@endphp
      
    <script>
        window.translations = {!! json_encode($translations) !!};
    </script>
