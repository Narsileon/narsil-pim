<x-narsil::blocks.combobox.combobox-root
    :id="$id"
    :multiple="$multiple"
    :name="$name"
    :options="$options"
    :required="$required"
    :value="$value"
    {{ $attributes->twMerge() }}
    x-on:combobox-change="translationValues[fieldLanguage] = $event.detail.value"
    x-on:field-language-change.window="value = translationValues[$event.detail.value] ?? ''"
    x-on:form-language-change.window="value = translationValues[$event.detail.value] ?? ''"
/>
