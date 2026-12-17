/* ----------------------------------------------------------------------------
 * Easy!Appointments - Online Appointment Scheduler
 *
 * @package     EasyAppointments
 * @author      A.Tselegidis <alextselegidis@gmail.com>
 * @copyright   Copyright (c) Alex Tselegidis
 * @license     https://opensource.org/licenses/GPL-3.0 - GPLv3
 * @link        https://easyappointments.org
 * @since       v1.5.0
 * ---------------------------------------------------------------------------- */

/**
 * Business settings page.
 *
 * This module implements the functionality of the business settings page.
 */
App.Pages.BusinessSettings = (function () {
    const $saveSettings = $('#save-settings');
    const $applyGlobalWorkingPlan = $('#apply-global-working-plan');
    const $appointmentStatusOptions = $('#appointment-status-options');
    const moment = window.moment;
    let workingPlanManager = null;

    /**
     * Render Patient Online Booking Working Plan table dynamically from DB setting.
     */
    function setupPatientWorkingPlan(patientPlan) {
        const weekDayId = App.Utils.Date.getWeekdayId(vars('first_weekday'));
        const sortedPlan = App.Utils.Date.sortWeekDictionary(patientPlan, weekDayId);
        const timeFormat = vars('time_format') === 'regular' ? 'h:mm a' : 'HH:mm';
        const $tbody = $('.patient-working-plan tbody');

        $tbody.empty();

        $.each(sortedPlan, function (dayKey, dayData) {
            const dayLabel = App.Utils.String.upperCaseFirstLetter(lang(dayKey));
            const checkboxId = 'patient-' + dayKey;

            $('<tr/>', {
                html: [
                    $('<td/>', {
                        html: $('<div/>', {
                            class: 'checkbox form-check',
                            html: [
                                $('<input/>', {
                                    class: 'form-check-input patient-day-checkbox',
                                    type: 'checkbox',
                                    id: checkboxId,
                                    'data-day': dayKey,
                                }),
                                $('<label/>', {
                                    class: 'form-check-label',
                                    text: dayLabel,
                                    for: checkboxId,
                                }),
                            ],
                        }),
                    }),
                    $('<td/>', {
                        html: $('<input/>', {
                            id: checkboxId + '-start',
                            class: 'patient-work-start form-control form-control-sm',
                            type: 'text',
                        }),
                    }),
                    $('<td/>', {
                        html: $('<input/>', {
                            id: checkboxId + '-end',
                            class: 'patient-work-end form-control form-control-sm',
                            type: 'text',
                        }),
                    }),
                ],
            }).appendTo($tbody);

            if (dayData && dayData.start && dayData.end) {
                $('#' + checkboxId).prop('checked', true);
                $('#' + checkboxId + '-start').val(moment(dayData.start, 'HH:mm').format(timeFormat).toLowerCase());
                $('#' + checkboxId + '-end').val(moment(dayData.end, 'HH:mm').format(timeFormat).toLowerCase());
            } else {
                $('#' + checkboxId).prop('checked', false);
                $('#' + checkboxId + '-start').prop('disabled', true);
                $('#' + checkboxId + '-end').prop('disabled', true);
            }
        });

        App.Utils.UI.initializeTimePicker($('.patient-working-plan input:text'), {
            onChange: (selectedDates, dateStr, instance) => {
                if (!selectedDates.length) return;
                const startMoment = moment(selectedDates[0]);
                const $workEnd = $(instance.input).closest('tr').find('.patient-work-end');
                const endDate = App.Utils.UI.getDateTimePickerValue($workEnd);
                if (endDate && startMoment.isAfter(moment(endDate))) {
                    App.Utils.UI.setDateTimePickerValue($workEnd, startMoment.add(1, 'hour').toDate());
                }
            },
        });

        $tbody.off('click', '.patient-day-checkbox').on('click', '.patient-day-checkbox', function () {
            const id = $(this).attr('id');
            const isRegular = vars('time_format') === 'regular';
            const defStart = isRegular ? '9:00 am' : '09:00';
            const defEnd = isRegular ? '5:00 pm' : '17:00';

            if ($(this).prop('checked')) {
                $('#' + id + '-start').prop('disabled', false).val(defStart);
                $('#' + id + '-end').prop('disabled', false).val(defEnd);
            } else {
                $('#' + id + '-start').prop('disabled', true).val('');
                $('#' + id + '-end').prop('disabled', true).val('');
            }
        });
    }

    /**
     * Collect and validate Patient Online Booking Working Plan.
     */
    function getPatientWorkingPlan() {
        const timeFormat = vars('time_format') === 'regular' ? 'h:mm a' : 'HH:mm';
        const patientPlan = {};
        let isValid = true;

        $('.patient-working-plan .patient-day-checkbox').each(function () {
            const dayKey = $(this).data('day');
            const id = $(this).attr('id');

            if ($(this).prop('checked')) {
                const startMoment = moment($('#' + id + '-start').val(), timeFormat);
                const endMoment = moment($('#' + id + '-end').val(), timeFormat);

                if (!startMoment.isValid() || !endMoment.isValid() || startMoment.isSameOrAfter(endMoment)) {
                    isValid = false;
                    App.Layouts.Backend.displayNotification(
                        `${App.Utils.String.upperCaseFirstLetter(lang(dayKey))}: Patient start time must be before end time.`,
                    );
                    return false;
                }

                patientPlan[dayKey] = {
                    start: startMoment.format('HH:mm'),
                    end: endMoment.format('HH:mm'),
                    breaks: [],
                };
            } else {
                patientPlan[dayKey] = null;
            }
        });

        return isValid ? patientPlan : null;
    }

    /**
     * Check if the form has invalid values.
     *
     * @return {Boolean}
     */
    function isInvalid() {
        try {
            $('#business-settings .is-invalid').removeClass('is-invalid');

            let missingRequiredFields = false;

            $('#business-settings .required').each((index, requiredField) => {
                const $requiredField = $(requiredField);

                if (!$requiredField.val()) {
                    $requiredField.addClass('is-invalid');
                    missingRequiredFields = true;
                }
            });

            if (missingRequiredFields) {
                throw new Error(lang('fields_are_required'));
            }

            return false;
        } catch (error) {
            App.Layouts.Backend.displayNotification(error.message);
            return true;
        }
    }

    function deserialize(businessSettings) {
        businessSettings.forEach((businessSetting) => {
            const $field = $('[data-field="' + businessSetting.name + '"]');

            $field.is(':checkbox')
                ? $field.prop('checked', Boolean(Number(businessSetting.value)))
                : $field.val(businessSetting.value);
        });
    }

       function serialize() {
        const businessSettings = [];

        $('[data-field]').each((index, field) => {
            const $field = $(field);
            businessSettings.push({
                name: $field.data('field'),
                value: $field.is(':checkbox') ? Number($field.prop('checked')) : $field.val(),
            });
        });

        const workingPlan = workingPlanManager.get();
        if (workingPlan === null) {
            return null;
        }

        const patientWorkingPlan = getPatientWorkingPlan();
        if (patientWorkingPlan === null) {
            return null;
        }

        // Main Breaks ko automatically Patient Working Plan mein sync karein
        Object.keys(patientWorkingPlan).forEach((dayKey) => {
            if (patientWorkingPlan[dayKey] && workingPlan[dayKey] && Array.isArray(workingPlan[dayKey].breaks)) {
                patientWorkingPlan[dayKey].breaks = workingPlan[dayKey].breaks;
            }
        });

        businessSettings.push({
            name: 'company_working_plan',
            value: JSON.stringify(workingPlan),
        });

        businessSettings.push({
            name: 'patient_working_plan',
            value: JSON.stringify(patientWorkingPlan),
        });

        const appointmentStatusOptions = App.Components.AppointmentStatusOptions.getOptions($appointmentStatusOptions);
        businessSettings.push({
            name: 'appointment_status_options',
            value: JSON.stringify(appointmentStatusOptions),
        });

        return businessSettings;
    }


    /**
     * Save the account information.
     */
    function onSaveSettingsClick() {
        if (isInvalid()) {
            App.Layouts.Backend.displayNotification(lang('settings_are_invalid'));

            return;
        }

        const businessSettings = serialize();

        if (businessSettings === null) {
            return;
        }

        App.Http.BusinessSettings.save(businessSettings).done(() => {
            App.Layouts.Backend.displayNotification(lang('settings_saved'));
        });
    }

    /**
     * Save the global working plan information.
     */
    function onApplyGlobalWorkingPlan() {
        const buttons = [
            {
                text: lang('cancel'),
                click: (event, messageModal) => {
                    messageModal.hide();
                },
            },
            {
                text: 'OK',
                click: (event, messageModal) => {
                    const workingPlan = workingPlanManager.get();

                    if (workingPlan === null) {
                        messageModal.hide();
                        return;
                    }

                    App.Http.BusinessSettings.applyGlobalWorkingPlan(workingPlan)
                        .done(() => {
                            App.Layouts.Backend.displayNotification(lang('working_plans_got_updated'));
                        })
                        .always(() => {
                            messageModal.hide();
                        });
                },
            },
        ];

        App.Utils.Message.show(lang('working_plan'), lang('overwrite_existing_working_plans'), buttons);
    }

    /**
     * Initialize the module.
     */
    function initialize() {
        const businessSettings = vars('business_settings');

        deserialize(businessSettings);

        let companyWorkingPlan = {};
        let patientWorkingPlan = null;
        let appointmentStatusOptions = [];

        businessSettings.forEach((businessSetting) => {
            if (businessSetting.name === 'company_working_plan') {
                companyWorkingPlan = JSON.parse(businessSetting.value);
            }

            if (businessSetting.name === 'patient_working_plan' && businessSetting.value) {
                patientWorkingPlan = JSON.parse(businessSetting.value);
            }

            if (businessSetting.name === 'appointment_status_options') {
                appointmentStatusOptions = JSON.parse(businessSetting.value);
            }
        });

        workingPlanManager = new App.Utils.WorkingPlan();
        workingPlanManager.setup(companyWorkingPlan);
        workingPlanManager.timepickers(false);
        workingPlanManager.addEventListeners();

        setupPatientWorkingPlan(patientWorkingPlan || companyWorkingPlan);

        App.Components.AppointmentStatusOptions.setOptions($appointmentStatusOptions, appointmentStatusOptions);

        $saveSettings.on('click', onSaveSettingsClick);

        $applyGlobalWorkingPlan.on('click', onApplyGlobalWorkingPlan);
    }

    document.addEventListener('DOMContentLoaded', initialize);

    return {};
})();
