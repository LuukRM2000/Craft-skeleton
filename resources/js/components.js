import { defineAsyncComponent } from 'vue';

const kebabize = (str) => {
    return str
        .split('')
        .map((letter, idx) => {
            return letter.toUpperCase() === letter
                ? `${idx !== 0 ? '-' : ''}${letter.toLowerCase()}`
                : letter;
        })
        .join('');
};

export default async function (app) {
    const asyncElements = import.meta.glob(['./components/*.vue']);
    for (const file in asyncElements) {
        let fileName = file.split('/').pop().split('.').shift();
        app.component(
            'v-' + kebabize(fileName),
            defineAsyncComponent(asyncElements[file]),
        );
    }
}
