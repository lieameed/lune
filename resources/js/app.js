//
const parseLocalDate = (value) => {
    const match = /^(\d{4})-(\d{2})-(\d{2})$/.exec(value ?? '');

    if (!match) {
        return null;
    }

    const [, yearValue, monthValue, dayValue] = match;
    const year = Number(yearValue);
    const month = Number(monthValue) - 1;
    const day = Number(dayValue);
    const date = new Date(year, month, day);

    if (date.getFullYear() !== year || date.getMonth() !== month || date.getDate() !== day) {
        return null;
    }

    return date;
};

const formatLocalDate = (date) => {
    const year = date.getFullYear();
    const month = String(date.getMonth() + 1).padStart(2, '0');
    const day = String(date.getDate()).padStart(2, '0');

    return `${year}-${month}-${day}`;
};

const startOfMonth = (date) => new Date(date.getFullYear(), date.getMonth(), 1);

document.querySelectorAll('[data-custom-select]').forEach((wrapper) => {
    const nativeSelect = wrapper.querySelector('[data-select-native]');
    const trigger = wrapper.querySelector('[data-select-trigger]');
    const valueLabel = wrapper.querySelector('[data-select-value]');
    const listbox = wrapper.querySelector('[data-select-options]');
    const label = document.querySelector(`label[for="${nativeSelect?.id}"]`);

    if (
        !(nativeSelect instanceof HTMLSelectElement)
        || !(trigger instanceof HTMLButtonElement)
        || !(valueLabel instanceof HTMLElement)
        || !(listbox instanceof HTMLElement)
        || !(label instanceof HTMLLabelElement)
    ) {
        return;
    }

    const optionButtons = Array.from(nativeSelect.options)
        .filter((option) => option.value !== '' && !option.disabled)
        .map((option) => {
            const button = document.createElement('button');

            button.type = 'button';
            button.setAttribute('role', 'option');
            button.dataset.value = option.value;
            button.setAttribute('aria-selected', 'false');
            button.className = 'flex w-full items-center rounded-lg px-3 py-2.5 text-left text-sm text-[#D4C5B9] transition hover:bg-[#2A211C] focus:bg-[#2A211C] focus:outline-none focus-visible:ring-2 focus-visible:ring-inset focus-visible:ring-[#A8907D]';
            button.textContent = option.textContent.trim();
            listbox.append(button);

            return button;
        });

    const updateSelection = () => {
        const selectedOption = nativeSelect.options[nativeSelect.selectedIndex];

        valueLabel.textContent = selectedOption?.textContent.trim() ?? '';
        valueLabel.classList.toggle('text-[#A09893]', nativeSelect.value === '');
        valueLabel.classList.toggle('text-[#F3EFEA]', nativeSelect.value !== '');

        optionButtons.forEach((button) => {
            const isSelected = button.dataset.value === nativeSelect.value;

            button.setAttribute('aria-selected', String(isSelected));
            button.classList.toggle('bg-[#2A211C]', isSelected);
            button.classList.toggle('text-[#F3EFEA]', isSelected);
            button.classList.toggle('text-[#D4C5B9]', !isSelected);
        });
    };

    const closeListbox = (returnFocus = false) => {
        listbox.classList.add('hidden');
        trigger.setAttribute('aria-expanded', 'false');

        if (returnFocus) {
            trigger.focus();
        }
    };

    const openListbox = (focusLast = false) => {
        listbox.classList.remove('hidden');
        trigger.setAttribute('aria-expanded', 'true');

        const selectedIndex = optionButtons.findIndex((button) => button.dataset.value === nativeSelect.value);
        const focusIndex = selectedIndex < 0
            ? (focusLast ? optionButtons.length - 1 : 0)
            : selectedIndex;

        optionButtons[focusIndex]?.focus();
    };

    const selectOption = (button) => {
        nativeSelect.value = button.dataset.value;
        nativeSelect.dispatchEvent(new Event('input', { bubbles: true }));
        nativeSelect.dispatchEvent(new Event('change', { bubbles: true }));
        updateSelection();
        closeListbox(true);
    };

    listbox.addEventListener('click', (event) => {
        if (!(event.target instanceof Element)) {
            return;
        }

        const optionButton = event.target.closest('[role="option"]');

        if (optionButton instanceof HTMLButtonElement) {
            selectOption(optionButton);
        }
    });

    listbox.addEventListener('keydown', (event) => {
        const currentIndex = optionButtons.indexOf(document.activeElement);

        if (event.key === 'ArrowDown' || event.key === 'ArrowUp') {
            event.preventDefault();
            const direction = event.key === 'ArrowDown' ? 1 : -1;
            const nextIndex = (currentIndex + direction + optionButtons.length) % optionButtons.length;

            optionButtons[nextIndex]?.focus();
        } else if (event.key === 'Home' || event.key === 'End') {
            event.preventDefault();
            optionButtons[event.key === 'Home' ? 0 : optionButtons.length - 1]?.focus();
        } else if (event.key === 'Escape') {
            event.preventDefault();
            closeListbox(true);
        } else if (event.key === 'Enter' || event.key === ' ') {
            event.preventDefault();
            const focusedOption = optionButtons[currentIndex];

            if (focusedOption) {
                selectOption(focusedOption);
            }
        }
    });

    trigger.addEventListener('click', () => {
        if (trigger.getAttribute('aria-expanded') === 'true') {
            closeListbox();
        } else {
            openListbox();
        }
    });

    trigger.addEventListener('keydown', (event) => {
        if (event.key === 'ArrowDown' || event.key === 'Enter' || event.key === ' ') {
            event.preventDefault();
            openListbox();
        } else if (event.key === 'ArrowUp') {
            event.preventDefault();
            openListbox(true);
        }
    });

    wrapper.addEventListener('focusout', () => {
        requestAnimationFrame(() => {
            if (!wrapper.contains(document.activeElement)) {
                closeListbox();
            }
        });
    });

    document.addEventListener('pointerdown', (event) => {
        if (!wrapper.contains(event.target)) {
            closeListbox();
        }
    });

    updateSelection();
    nativeSelect.classList.add('hidden');
    nativeSelect.setAttribute('aria-hidden', 'true');
    nativeSelect.tabIndex = -1;
    label.htmlFor = trigger.id;
    trigger.classList.remove('hidden');
    trigger.classList.add('flex');
});

document.querySelectorAll('[data-date-picker]').forEach((picker) => {
    const nativeDate = picker.querySelector('[data-date-native]');
    const trigger = picker.querySelector('[data-date-trigger]');
    const dateValue = picker.querySelector('[data-date-value]');
    const calendar = picker.querySelector('[data-date-calendar]');
    const monthLabel = picker.querySelector('[data-calendar-month]');
    const daysGrid = picker.querySelector('[data-calendar-days]');
    const previousMonthButton = picker.querySelector('[data-calendar-prev]');
    const nextMonthButton = picker.querySelector('[data-calendar-next]');
    const minDateLabel = picker.querySelector('[data-calendar-min-date]');
    const label = document.querySelector(`label[for="${nativeDate?.id}"]`);

    if (
        !(nativeDate instanceof HTMLInputElement)
        || !(trigger instanceof HTMLButtonElement)
        || !(dateValue instanceof HTMLElement)
        || !(calendar instanceof HTMLElement)
        || !(monthLabel instanceof HTMLElement)
        || !(daysGrid instanceof HTMLElement)
        || !(previousMonthButton instanceof HTMLButtonElement)
        || !(nextMonthButton instanceof HTMLButtonElement)
        || !(minDateLabel instanceof HTMLElement)
        || !(label instanceof HTMLLabelElement)
    ) {
        return;
    }

    const minDate = parseLocalDate(nativeDate.min);

    if (!minDate) {
        return;
    }

    const minDateValue = formatLocalDate(minDate);
    const minMonth = startOfMonth(minDate);
    const todayValue = formatLocalDate(new Date());
    const displayDateFormatter = new Intl.DateTimeFormat('en-GB', {
        day: '2-digit',
        month: '2-digit',
        year: 'numeric',
    });
    const accessibleDateFormatter = new Intl.DateTimeFormat('en-US', {
        weekday: 'long',
        month: 'long',
        day: 'numeric',
        year: 'numeric',
    });
    const monthFormatter = new Intl.DateTimeFormat('en-US', {
        month: 'long',
        year: 'numeric',
    });
    let visibleMonth = startOfMonth(parseLocalDate(nativeDate.value) ?? minDate);
    let focusDate = parseLocalDate(nativeDate.value) ?? minDate;

    const updateDateLabel = () => {
        const selectedDate = parseLocalDate(nativeDate.value);

        if (selectedDate) {
            dateValue.textContent = displayDateFormatter.format(selectedDate);
            dateValue.classList.remove('text-[#A09893]');
            dateValue.classList.add('text-[#F3EFEA]');

            return;
        }

        dateValue.textContent = 'Choose a date';
        dateValue.classList.add('text-[#A09893]');
        dateValue.classList.remove('text-[#F3EFEA]');
    };

    const focusCalendarDay = () => {
        daysGrid.querySelector('[tabindex="0"]')?.focus();
    };

    const renderCalendar = () => {
        const year = visibleMonth.getFullYear();
        const month = visibleMonth.getMonth();
        const daysInMonth = new Date(year, month + 1, 0).getDate();
        const firstWeekday = new Date(year, month, 1).getDay();
        const selectedDateValue = nativeDate.value;
        let focusDateValue = formatLocalDate(focusDate);

        if (
            focusDate.getFullYear() !== year
            || focusDate.getMonth() !== month
            || focusDateValue < minDateValue
        ) {
            const selectedDate = parseLocalDate(selectedDateValue);

            focusDateValue = selectedDate
                && selectedDate.getFullYear() === year
                && selectedDate.getMonth() === month
                && selectedDateValue >= minDateValue
                ? selectedDateValue
                : '';

            if (focusDateValue === '') {
                for (let day = 1; day <= daysInMonth; day += 1) {
                    const candidate = new Date(year, month, day);

                    if (formatLocalDate(candidate) >= minDateValue) {
                        focusDateValue = formatLocalDate(candidate);
                        break;
                    }
                }
            }
        }

        monthLabel.textContent = monthFormatter.format(visibleMonth);
        previousMonthButton.disabled = visibleMonth <= minMonth;
        daysGrid.replaceChildren();

        for (let cell = 0; cell < 42; cell += 1) {
            const day = cell - firstWeekday + 1;

            if (day < 1 || day > daysInMonth) {
                const emptyCell = document.createElement('span');

                emptyCell.className = 'h-9';
                emptyCell.setAttribute('aria-hidden', 'true');
                daysGrid.append(emptyCell);

                continue;
            }

            const date = new Date(year, month, day);
            const dateValueString = formatLocalDate(date);
            const isDisabled = dateValueString < minDateValue;
            const isSelected = dateValueString === selectedDateValue && !isDisabled;
            const isToday = dateValueString === todayValue;
            const dayButton = document.createElement('button');

            dayButton.type = 'button';
            dayButton.dataset.calendarDate = dateValueString;
            dayButton.setAttribute('aria-label', accessibleDateFormatter.format(date));
            dayButton.setAttribute('aria-pressed', String(isSelected));
            dayButton.tabIndex = dateValueString === focusDateValue ? 0 : -1;
            dayButton.disabled = isDisabled;
            dayButton.className = 'flex size-9 items-center justify-center rounded-full text-sm transition focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#E8DCC4] disabled:cursor-not-allowed disabled:text-[#665F59]';

            if (isSelected) {
                dayButton.classList.add('bg-[#E8DCC4]', 'font-semibold', 'text-[#171412]');
            } else if (isToday && !isDisabled) {
                dayButton.classList.add('border', 'border-[#6A4A3A]', 'text-[#E8DCC4]');
            } else {
                dayButton.classList.add('text-[#D4C5B9]', 'hover:bg-[#2A211C]');
            }

            dayButton.textContent = String(day);

            if (isToday) {
                dayButton.setAttribute('aria-current', 'date');
            }

            daysGrid.append(dayButton);
        }
    };

    const closeCalendar = (returnFocus = false) => {
        calendar.classList.add('hidden');
        trigger.setAttribute('aria-expanded', 'false');

        if (returnFocus) {
            trigger.focus();
        }
    };

    const openCalendar = () => {
        const selectedDate = parseLocalDate(nativeDate.value);
        const initialDate = selectedDate && nativeDate.value >= minDateValue
            ? selectedDate
            : minDate;

        visibleMonth = startOfMonth(initialDate);
        focusDate = initialDate;
        renderCalendar();
        calendar.classList.remove('hidden');
        trigger.setAttribute('aria-expanded', 'true');
        focusCalendarDay();
    };

    const moveCalendarMonth = (amount) => {
        const targetMonth = new Date(visibleMonth.getFullYear(), visibleMonth.getMonth() + amount, 1);

        if (targetMonth < minMonth) {
            return;
        }

        const targetDay = Math.min(focusDate.getDate(), new Date(targetMonth.getFullYear(), targetMonth.getMonth() + 1, 0).getDate());
        const targetDate = new Date(targetMonth.getFullYear(), targetMonth.getMonth(), targetDay);

        visibleMonth = targetMonth;
        focusDate = targetDate < minDate ? minDate : targetDate;
        renderCalendar();
        focusCalendarDay();
    };

    trigger.addEventListener('click', () => {
        if (trigger.getAttribute('aria-expanded') === 'true') {
            closeCalendar();
        } else {
            openCalendar();
        }
    });

    previousMonthButton.addEventListener('click', () => moveCalendarMonth(-1));
    nextMonthButton.addEventListener('click', () => moveCalendarMonth(1));

    daysGrid.addEventListener('click', (event) => {
        if (!(event.target instanceof Element)) {
            return;
        }

        const dayButton = event.target.closest('button[data-calendar-date]');

        if (!(dayButton instanceof HTMLButtonElement) || dayButton.disabled) {
            return;
        }

        nativeDate.value = dayButton.dataset.calendarDate;
        nativeDate.dispatchEvent(new Event('input', { bubbles: true }));
        nativeDate.dispatchEvent(new Event('change', { bubbles: true }));
        updateDateLabel();
        closeCalendar(true);
    });

    daysGrid.addEventListener('keydown', (event) => {
        const activeButton = event.target instanceof Element
            ? event.target.closest('button[data-calendar-date]')
            : null;
        const activeDate = activeButton instanceof HTMLButtonElement
            ? parseLocalDate(activeButton.dataset.calendarDate)
            : null;

        if (!activeDate) {
            return;
        }

        if (event.key === 'Escape') {
            event.preventDefault();
            closeCalendar(true);

            return;
        }

        if (event.key === 'PageUp' || event.key === 'PageDown') {
            event.preventDefault();
            moveCalendarMonth((event.key === 'PageUp' ? -1 : 1) * (event.shiftKey ? 12 : 1));

            return;
        }

        const dayOffsets = {
            ArrowLeft: -1,
            ArrowRight: 1,
            ArrowUp: -7,
            ArrowDown: 7,
            Home: -activeDate.getDay(),
            End: 6 - activeDate.getDay(),
        };
        const offset = dayOffsets[event.key];

        if (offset === undefined) {
            return;
        }

        event.preventDefault();
        const nextDate = new Date(activeDate);

        nextDate.setDate(nextDate.getDate() + offset);
        focusDate = formatLocalDate(nextDate) < minDateValue ? minDate : nextDate;
        visibleMonth = startOfMonth(focusDate);
        renderCalendar();
        focusCalendarDay();
    });

    calendar.addEventListener('keydown', (event) => {
        if (event.key === 'Escape') {
            event.preventDefault();
            closeCalendar(true);
        }
    });

    picker.addEventListener('focusout', () => {
        requestAnimationFrame(() => {
            if (!picker.contains(document.activeElement)) {
                closeCalendar();
            }
        });
    });

    document.addEventListener('pointerdown', (event) => {
        if (!picker.contains(event.target)) {
            closeCalendar();
        }
    });

    updateDateLabel();
    minDateLabel.textContent = displayDateFormatter.format(minDate);
    nativeDate.classList.add('hidden');
    nativeDate.setAttribute('aria-hidden', 'true');
    nativeDate.tabIndex = -1;
    label.htmlFor = trigger.id;
    trigger.classList.remove('hidden');
    trigger.classList.add('flex');
});

const configureImagePreview = ({
    inputSelector,
    nameSelector,
    previewSelector,
    emptyName,
    placeholderSelector = null,
    selectedSelector = null,
}) => {
    const imageInput = document.querySelector(inputSelector);
    const imageName = document.querySelector(nameSelector);
    const imagePreview = document.querySelector(previewSelector);
    const imagePlaceholder = placeholderSelector ? document.querySelector(placeholderSelector) : null;
    const imageSelected = selectedSelector ? document.querySelector(selectedSelector) : null;

    if (
        !(imageInput instanceof HTMLInputElement)
        || !(imageName instanceof HTMLElement)
        || !(imagePreview instanceof HTMLImageElement)
        || (placeholderSelector !== null && !(imagePlaceholder instanceof HTMLElement))
        || (selectedSelector !== null && !(imageSelected instanceof HTMLElement))
    ) {
        return;
    }

    let previewUrl = null;

    const clearPreview = () => {
        if (previewUrl) {
            URL.revokeObjectURL(previewUrl);
            previewUrl = null;
        }

        imagePreview.removeAttribute('src');
        imagePreview.classList.add('hidden');
    };

    imageInput.addEventListener('change', () => {
        clearPreview();

        const file = imageInput.files?.[0];

        if (!file) {
            imageName.textContent = emptyName;
            imagePlaceholder?.classList.remove('hidden');
            imageSelected?.classList.add('hidden');
            imageSelected?.classList.remove('flex');

            return;
        }

        imageName.textContent = file.name;

        if (!file.type.startsWith('image/')) {
            imagePlaceholder?.classList.remove('hidden');

            return;
        }

        previewUrl = URL.createObjectURL(file);
        imagePreview.src = previewUrl;
        imagePreview.classList.remove('hidden');
        imagePlaceholder?.classList.add('hidden');
        imageSelected?.classList.remove('hidden');
        imageSelected?.classList.add('flex');
    });

    window.addEventListener('pagehide', () => {
        if (previewUrl) {
            URL.revokeObjectURL(previewUrl);
        }
    }, { once: true });
};

configureImagePreview({
    inputSelector: '#image',
    nameSelector: '#image-name',
    previewSelector: '#image-preview',
    emptyName: 'No photo selected',
});

configureImagePreview({
    inputSelector: '#reference_image',
    nameSelector: '#reference-image-name',
    previewSelector: '#reference-image-preview',
    emptyName: 'No reference image selected',
    placeholderSelector: '#reference-image-prompt',
    selectedSelector: '#reference-image-selected',
});

document.querySelectorAll('dialog[data-order-confirmation]').forEach((dialog) => {
    if (dialog instanceof HTMLDialogElement) {
        dialog.showModal();
    }
});
