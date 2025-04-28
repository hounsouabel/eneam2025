<script  src="{{ URL::asset('assets/libs/bootstrap/bootstrap.min.js') }}"></script>
<script  src="{{ URL::asset('assets/libs/simplebar/simplebar.min.js') }}"></script>
<script  src="{{ URL::asset('assets/libs/node-waves/node-waves.min.js') }}"></script>
<script  src="{{ URL::asset('assets/libs/feather-icons/feather-icons.min.js') }}"></script>
<script  src="{{ URL::asset('assets/js/pages/plugins/lord-icon-2.1.0.min.js') }}"></script>
{{--<script  src="{{ URL::asset('assets/js/plugins.min.js') }}"></script>--}}
<script  src="{{ URL::asset('assets/libs/choices.js/choices.js.min.js') }}"></script>

<script  src="{{ URL::asset('assets/libs/dropzone/dropzone.min.js') }}"></script>
<script  src="{{ URL::asset('assets/libs/cleave.js/cleave.js.min.js') }}"></script>
<script  src="{{ URL::asset('assets/libs/flatpickr/flatpickr.min.js') }}"></script>


<!-- Sweet Alerts js -->
<script  src="{{ URL::asset('assets/libs/sweetalert2/sweetalert2.min.js') }}"></script>
<script  src="{{ URL::asset('assets/js/pages/sweetalerts.init.js') }}"></script>

{{-- Select2 init --}}
<script  src="{{ URL::asset('assets/js/pages/jquery-3.6.0.min.js') }}"></script>
<script  src="{{ URL::asset('assets/js/pages/select2.min.js') }}"></script>

<script  src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.8/dist/umd/popper.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/notyf/3.10.0/notyf.min.js"></script>

<script>
    $(function() {
        $("[data-toggle=\"tooltip\"]").tooltip();
    });
</script>

<script  src="https://unpkg.com/htmx.org@2.0.4"></script>

<script>
    // Sélectionner tous les champs avec la classe 'number-input'
    const inputs = document.querySelectorAll('.number-input');

    // Ajouter un gestionnaire d'événements à chaque champ
    inputs.forEach(input => {

    input.addEventListener('input', (event) => {
        // Retirer les espaces existants pour obtenir le vrai nombre
        let value = event.target.value.replace(/\s+/g, '');

        // Vérifier si la valeur est un nombre
        if (!isNaN(value) && value !== '') {
        // Ajouter les espaces comme séparateurs de milliers
        value = Number(value).toLocaleString('fr-FR').replace(/,/g, ' ');

        // Mettre à jour la valeur de l'input
        event.target.value = value;
        } else if (value === '') {
        // Si le champ est vide, laisser vide
        event.target.value = '';
        }
    });
    });
</script>


<script type="text/javascript">
    $(document.body).on('year', function () {
        const notyf = new Notyf({
            duration: 10000,
            position: {
                x: 'right',
                y: 'top',
            },
        });

        notyf.success({
            message: 'Donnée de l\'année ' + '{{ session()->get('year') }} chargée',
        })
    })
</script>

<script>
	/**
		 * Choices Select plugin
		 */
		 var choicesExamples = document.querySelectorAll("[data-choices]");
		Array.from(choicesExamples).forEach(function (item) {
			var choiceData = {};
			var isChoicesVal = item.attributes;
			if (isChoicesVal["data-choices-groups"]) {
				choiceData.placeholderValue = "This is a placeholder set in the config";
			}
			if (isChoicesVal["data-choices-search-false"]) {
				choiceData.searchEnabled = false;
			}
			if (isChoicesVal["data-choices-search-true"]) {
				choiceData.searchEnabled = true;
			}
			if (isChoicesVal["data-choices-removeItem"]) {
				choiceData.removeItemButton = true;
			}
			if (isChoicesVal["data-choices-sorting-false"]) {
				choiceData.shouldSort = false;
			}
			if (isChoicesVal["data-choices-sorting-true"]) {
				choiceData.shouldSort = true;
			}
			if (isChoicesVal["data-choices-multiple-remove"]) {
				choiceData.removeItemButton = true;
			}
			if (isChoicesVal["data-choices-limit"]) {
				choiceData.maxItemCount = isChoicesVal["data-choices-limit"].value.toString();
			}
			if (isChoicesVal["data-choices-limit"]) {
				choiceData.maxItemCount = isChoicesVal["data-choices-limit"].value.toString();
			}
			if (isChoicesVal["data-choices-editItem-true"]) {
				choiceData.maxItemCount = true;
			}
			if (isChoicesVal["data-choices-editItem-false"]) {
				choiceData.maxItemCount = false;
			}
			if (isChoicesVal["data-choices-text-unique-true"]) {
				choiceData.duplicateItemsAllowed = false;
			}
			if (isChoicesVal["data-choices-text-disabled-true"]) {
				choiceData.addItems = false;
			}
			isChoicesVal["data-choices-text-disabled-true"] ? new Choices(item, choiceData).disable() : new Choices(item, choiceData);
		});

		/**
		 * flatpickr
		 */
    var flatpickrExamples = document.querySelectorAll("[data-provider]");
		Array.from(flatpickrExamples).forEach(function (item) {
			if (item.getAttribute("data-provider") == "flatpickr") {
				var dateData = {};
				var isFlatpickerVal = item.attributes;
				if (isFlatpickerVal["data-date-format"])
					dateData.dateFormat = isFlatpickerVal["data-date-format"].value.toString();
				if (isFlatpickerVal["data-enable-time"]) {
					(dateData.enableTime = true),
					(dateData.dateFormat = isFlatpickerVal["data-date-format"].value.toString() + " H:i");
				}
				if (isFlatpickerVal["data-altFormat"]) {
					(dateData.altInput = true),
					(dateData.altFormat = isFlatpickerVal["data-altFormat"].value.toString());
				}
				if (isFlatpickerVal["data-minDate"]) {
					dateData.minDate = isFlatpickerVal["data-minDate"].value.toString();
					dateData.dateFormat = isFlatpickerVal["data-date-format"].value.toString();
				}
				if (isFlatpickerVal["data-maxDate"]) {
					dateData.maxDate = isFlatpickerVal["data-maxDate"].value.toString();
					dateData.dateFormat = isFlatpickerVal["data-date-format"].value.toString();
				}
				if (isFlatpickerVal["data-deafult-date"]) {
					dateData.defaultDate = isFlatpickerVal["data-deafult-date"].value.toString();
					dateData.dateFormat = isFlatpickerVal["data-date-format"].value.toString();
				}
				if (isFlatpickerVal["data-multiple-date"]) {
					dateData.mode = "multiple";
					dateData.dateFormat = isFlatpickerVal["data-date-format"].value.toString();
				}
				if (isFlatpickerVal["data-range-date"]) {
					dateData.mode = "range";
					dateData.dateFormat = isFlatpickerVal["data-date-format"].value.toString();
				}
				if (isFlatpickerVal["data-inline-date"]) {
					(dateData.inline = true),
					(dateData.defaultDate = isFlatpickerVal["data-deafult-date"].value.toString());
					dateData.dateFormat = isFlatpickerVal["data-date-format"].value.toString();
				}
				if (isFlatpickerVal["data-disable-date"]) {
					var dates = [];
					dates.push(isFlatpickerVal["data-disable-date"].value);
					dateData.disable = dates.toString().split(",");
				}
				if (isFlatpickerVal["data-week-number"]) {
					var dates = [];
					dates.push(isFlatpickerVal["data-week-number"].value);
					dateData.weekNumbers = true
				}
				flatpickr(item, {
                    mode: "single",
                    viewMode: "years",
                });
			} else if (item.getAttribute("data-provider") == "timepickr") {
				var timeData = {};
				var isTimepickerVal = item.attributes;
				if (isTimepickerVal["data-time-basic"]) {
					(timeData.enableTime = true),
					(timeData.noCalendar = true),
					(timeData.dateFormat = "H:i");
				}
				if (isTimepickerVal["data-time-hrs"]) {
					(timeData.enableTime = true),
					(timeData.noCalendar = true),
					(timeData.dateFormat = "H:i"),
					(timeData.time_24hr = true);
				}
				if (isTimepickerVal["data-min-time"]) {
					(timeData.enableTime = true),
					(timeData.noCalendar = true),
					(timeData.dateFormat = "H:i"),
					(timeData.minTime = isTimepickerVal["data-min-time"].value.toString());
				}
				if (isTimepickerVal["data-max-time"]) {
					(timeData.enableTime = true),
					(timeData.noCalendar = true),
					(timeData.dateFormat = "H:i"),
					(timeData.minTime = isTimepickerVal["data-max-time"].value.toString());
				}
				if (isTimepickerVal["data-default-time"]) {
					(timeData.enableTime = true),
					(timeData.noCalendar = true),
					(timeData.dateFormat = "H:i"),
					(timeData.defaultDate = isTimepickerVal["data-default-time"].value.toString());
				}
				if (isTimepickerVal["data-time-inline"]) {
					(timeData.enableTime = true),
					(timeData.noCalendar = true),
					(timeData.defaultDate = isTimepickerVal["data-time-inline"].value.toString());
					timeData.inline = true;
				}
				flatpickr(item, timeData);
			}
		});
</script>

@yield('script')

@yield('script-bottom')
