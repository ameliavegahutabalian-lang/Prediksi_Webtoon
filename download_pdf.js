function downloadPDF(fileName){

    const element = document.getElementById("pdf-content");

    const opt = {

        margin:10,

        filename:fileName,

        image:{
            type:'jpeg',
            quality:0.98
        },

        html2canvas:{
            scale:2,
            useCORS:true
        },

        jsPDF:{
            unit:'mm',
            format:'a4',
            orientation:'portrait'
        }

    };

    html2pdf()
        .set(opt)
        .from(element)
        .toPdf()
        .get('pdf')
        .then(function(pdf){

            window.open(pdf.output('bloburl'),'_blank');

        });

}