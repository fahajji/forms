document.addEventListener("DOMContentLoaded", () => {
    const title = document.getElementById("title");
    const description = document.getElementById("description");
    const type = document.querySelector("select[name='type']");
    const saveButton = document.getElementById("save-button");


    const minTitle = 3;
    const maxTitle = 255;
    const minDesc = 3;
    const formId = document.querySelector("input[name='id_form']").value;
    const questionId = document.querySelector("input[name='question']").value;

    const state = {
        titleValidSync: false,
        titleValidAsync: false,
        descValid: null,
        typeValid: false
    };

    let hasInteractedWithTitle = false;
    let hasInteractedWithType = false;
    let hasInteractedWithDescription = false;

    const updateSaveButton = () => {
        saveButton.disabled = !(state.titleValidSync && state.titleValidAsync && state.descValid && state.typeValid);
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
        input.classList.remove("is-invalid");
        const errorDiv = document.querySelector(errorSelector);
        if (errorDiv) {
            errorDiv.innerHTML = "";
        }
    };

    const validateTitleSync = () => {
        const titleValue = title.value.trim();

        if (titleValue.length < minTitle || titleValue.length > maxTitle) {
            if (hasInteractedWithTitle) {
                markInvalid(title, "Title length must be between 3 and 255 characters.", ".errors_title");
            }
            state.titleValidSync = false;
            state.titleValidAsync = false;
        } else {
            markValid(title);
            clearError(title, ".errors_title");
            state.titleValidSync = true;
            validateTitleAsync();
        }
    };

    const validateTitleAsync = () => {
        const titleValue = title.value.trim();

        fetch('http://localhost/prwb_2425_g03/question/validate_question', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
            },
            body: JSON.stringify({
                title: titleValue,
                form_id: formId,
                question_id: questionId
            })
        })
            .then(res => res.json())
            .then(data => {
                if (data.titleErrors && data.titleErrors.length > 0) {
                    markInvalid(title, data.titleErrors.join("<br>"), ".errors_title");
                    state.titleValidAsync = false;
                } else {
                    markValid(title);
                    clearError(title, ".errors_title");
                    state.titleValidAsync = true;
                }
                updateSaveButton();
            })
            .catch(() => {
                state.titleValidAsync = false;
                updateSaveButton();
            });
    };

    const validateDescription = () => {
        if (hasInteractedWithDescription) {
            const descValue = description.value.trim();
            if (descValue !== "" && descValue.length < minDesc) {
                markInvalid(description, "Description must be at least 3 characters long.", ".error_description");
                state.descValid = false;
            } else {
                markValid(description);
                clearError(description, ".error_description");
                state.descValid = true;
            }
        }
    };

    const validateType = () => {
        const typeValue = type.value;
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
    };

    const validateAll = () => {
        validateTitleSync();
        validateDescription();
        validateType();
        updateSaveButton();
    };

    title.addEventListener("input", () => {
        hasInteractedWithTitle = true;
        validateAll();
    });

    description.addEventListener("input", () => {
        hasInteractedWithDescription = true;
        validateAll();
    });

    type.addEventListener("change", () => {
        hasInteractedWithType = true;
        validateAll();
    });

    validateAll();
});
