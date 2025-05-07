document.addEventListener("DOMContentLoaded", () => {
    const title = document.getElementById("title");
    const description = document.getElementById("description");
    const type = document.querySelector("select[name='type']");
    const saveButton = document.getElementById("save-button");


    const minTitle = 3;
    const maxTitle = 60;
    const minDesc = 3;
    const formId = document.querySelector("input[name='id_form']").value;


    const state = {
        titleValid: false,
        descValid: true,
        typeValid: false
    };

    const updateSaveButton = () => {
        saveButton.disabled = !(state.titleValid && state.descValid && state.typeValid);
    };

    const markValid = (input) => {
        input.classList.remove("is-invalid");
        input.classList.add("is-valid");
    };


    const markInvalid = (input, message, selector) => {
        input.classList.remove("is-valid");
        input.classList.add("is-invalid");
        const errorDiv = document.querySelector(selector);
        if (errorDiv) {
            errorDiv.innerHTML = `<div class="text-danger"><li>${message}</li></div>`;
        }
    };

    const clearError = (input, errorSelector) => {
        input.classList.remove("is-invalid", "is-valid");
        const errorDiv = document.querySelector(errorSelector);
        if (errorDiv) {
            errorDiv.innerHTML = "";
        }
    };

    //Fais en sorte que les erreurs ne s'affichent pas dès le départ
    let hasInteractedWithType = false;
    let hasInteractedWithTitle = false;

    type.addEventListener("change", () => {
        hasInteractedWithType = true;
        validateAll();
    });

    title.addEventListener("input", () => {
        hasInteractedWithTitle = true;
        validateAll();
    });


    const validateAll = () => {
        const titleValue = title.value.trim();
        const descValue = description.value.trim();
        const typeValue = type.value;

        if (titleValue.length < minTitle || titleValue.length > maxTitle) {
            if (hasInteractedWithTitle) {
                markInvalid(title, ["Title length must be between 3 and 60."], ".errors_title");
            }
            state.titleValid = false;
        } else {
            markValid(title);
            clearError(title, ".errors_title");
            state.titleValid = true;
        }

        if (descValue !== "" && descValue.length < minDesc) {
            markInvalid(description, "Description must be at least 3 characters long.", ".error_description");
            state.descValid = false;
        } else {
            markValid(description);
            clearError(description, ".error_description");
            state.descValid = true;
        }


        if (typeValue === "") {
            if (hasInteractedWithType) {
                markInvalid(type, "You must select a question type.", ".error_type");
            }
            state.typeValid = false;
        } else {
            markValid(type);
            clearError(type, ".error_type");
            state.typeValid = true;
        }

        updateSaveButton();

        if (!state.titleValid && !state.typeValid) return;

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
                    markInvalid(description, data.descriptionError, ".error_description");
                    state.descValid = false;
                } else {
                    markValid(description);
                    clearError(description, ".error_description");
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
