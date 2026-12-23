import {
    ClassicEditor,
    Essentials,
    Paragraph,
    Heading,
    Bold,
    Italic,
    List,
    Link,
    BlockQuote,
    Table,
    TableToolbar,
    Image,
    ImageToolbar,
    ImageUpload,
    ImageResize,
    SimpleUploadAdapter,
    Alignment,
    FontSize,
    FontFamily,
    FontColor,
    FontBackgroundColor,
} from 'ckeditor5';

import 'ckeditor5/ckeditor5.css';

export const editor = ClassicEditor;

/*
|--------------------------------------------------------------------------
| Full Editor (Description)
|--------------------------------------------------------------------------
*/

export const longEeditorConfig = {
    licenseKey: 'GPL',

    plugins: [
        Essentials,
        Paragraph,
        Heading,
        Bold,
        Italic,
        List,
        Link,
        BlockQuote,
        Table,
        TableToolbar,
        Image,
        ImageToolbar,
        ImageUpload,
        ImageResize,
        SimpleUploadAdapter,
        Alignment,
        FontSize,
        FontFamily,
        FontColor,
        FontBackgroundColor,
    ],

    toolbar: [
        'undo',
        'redo',
        '|',
        'heading',
        '|',
        'fontSize',
        '|',
        'fontFamily',
        '|',
        'fontColor',
        '|',
        'fontBackgroundColor',
        '|',
        'bold',
        'italic',
        '|',
        'alignment',
        '|',
        'bulletedList',
        'numberedList',
        '|',
        'link',
        'blockQuote',
        '|',
        'insertTable',
        '|',
        'uploadImage',
    ],

    alignment: {
        options: [
            'left',
            'center',
            'right',
            'justify',
        ],
    },
    fontSize: {
        options: [
            10,
            12,
            14,
            'default',
            18,
            20,
            22,
            24,
            28,
        ],
        supportAllValues: true,
    },
        fontFamily: {
        supportAllValues: true
    },

    fontColor: {
        columns: 8
    },

    fontBackgroundColor: {
        columns: 8
    },

    image: {
        toolbar: [
            'imageTextAlternative',
            '|',
            'resizeImage',
        ],
    },

    simpleUpload: {
        uploadUrl: '/ckeditor/upload',

        headers: {
            'X-CSRF-TOKEN': document
                .querySelector('meta[name="csrf-token"]')
                ?.getAttribute('content'),
        },
    },
};

/*
|--------------------------------------------------------------------------
| Short Description Editor (No Image Upload)
|--------------------------------------------------------------------------
*/

export const shortEditorConfig = {
    licenseKey: 'GPL',

    plugins: [
        Essentials,
        Paragraph,
        Heading,
        Bold,
        Italic,
        List,
        Link,
        BlockQuote,
        Alignment,
        FontSize,
        FontFamily,
        FontColor,
        FontBackgroundColor,
    ],

    toolbar: [
        'undo',
        'redo',
        '|',
        'heading',
        '|',
        'fontSize',
        '|',
        'bold',
        'italic',
        '|',
        'fontFamily',
        '|',
        'fontColor',
        '|',
        'fontBackgroundColor',
        '|',
        'alignment',
        '|',
        'bulletedList',
        'numberedList',
        '|',
        'link',
        'blockQuote',
    ],

    alignment: {
        options: [
            'left',
            'center',
            'right',
            'justify',
        ],
    },
    fontSize: {
        options: [
            10,
            12,
            14,
            'default',
            18,
            20,
            22,
            24,
            28,
        ],
        supportAllValues: true,
    },
};