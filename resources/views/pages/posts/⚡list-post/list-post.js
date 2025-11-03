Alpine.data('counter', () => ({
    count: 0,
    increment() {
        this.count++
    }
}))
this.js.uploadFiles = function (e) {
    let filesX = e.target.files;
    for (let i = 0; i < filesX.length; i++) {
        let file = filesX[i];
        this.files.push({
            id: i,
            name: file.name,
            progress: 0,
        })
        this.upload('files.' + i + '.file', file,
            () => {
                this.files[i].progress = 100;
            }, () => {
                console.log("error while uploading")
            }, ($event) => {
                this.files[i].progress = $event.detail.progress;
            }, () => {
                console.log("upload cancel")
            });

    }
}
