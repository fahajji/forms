document.addEventListener("DOMContentLoaded", () => {
    const title = document.getElementById("title");
    const description = document.getElementById("description");
    const type = document.querySelector("select[name='type']");
    const saveButton = document.getElementById("save-button");

    const minTitle = 5;
    const maxTitle = 100;
    const minDesc = 10;
    const maxDesc = 300;
    const formId = document.querySelector("input[name='id_form']").value;
    const questionId = document.querySelector("input[name='question']").value;

    const state = {
        titleValid: false,
        descValid: true,
        typeValid: false
    };

    const updateSaveButton = () => {
        console.log("État des validations :", state);
        saveButton.disabled = !(state.titleValid && state.descValid && state.typeValid);
    };

    const markValid = (input) => {
        input.classList.remove("is-invalid");
        input.classList.add("is-valid");
    };

    const markInvalid = (input, msg, errorSelector) => {
        input.classList.remove("is-valid");
        input.classList.add("is-invalid");
        const errorDiv = document.querySelector(errorSelector);
        if (errorDiv) {
            errorDiv.innerHTML = `<ul class="text-danger"><li>${msg}</li></ul>`;
        }
    };

    const clearError = (input, errorSelector) => {
        input.classList.remove("is-invalid", "is-valid");
        const errorDiv = document.querySelector(errorSelector);
        if (errorDiv) {
            errorDiv.innerHTML = "";
        }
    };

    const validateAll = () => {
        const titleValue = title.value.trim();
        const descValue = description.value.trim();
        const typeValue = type.value;

        fetch('http://localhost/prwb_2425_g03/question/validate_question', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
            },
            body: JSON.stringify({
                title: titleValue,
                form_id: formId,
                question_id: questionId,
                type: typeValue,
                description: descValue
            })
        })
            .then(res => res.json())
            .then(data => {
                if (data.titleErrors.length > 0) {
                    markInvalid(title, data.titleErrors.join("<br>"), ".errors_title");
                    state.titleValid = false;
                } else {
                    markValid(title);
                    clearError(title, ".errors_title");
                    state.titleValid = true;
                }

                if (data.typeError) {
                    markInvalid(type, data.typeError, ".error_type");
                    state.typeValid = false;
                } else {
                    markValid(type);
                    clearError(type, ".error_type");
                    state.typeValid = true;
                }

                if (data.descriptionError) {
                    markInvalid(description, data.descriptionError, ".errors_description");
                    state.descValid = false;
                } else {
                    markValid(description);
                    clearError(description, ".errors_description");
                    state.descValid = true;
                }

                updateSaveButton();
            });
    };


    title.addEventListener("input", validateAll);
    description.addEventListener("input", validateAll);
    type.addEventListener("change", validateAll);

    validateAll();
});
