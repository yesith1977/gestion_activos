const { app, BrowserWindow } = require('electron');

let mainWindow;

app.whenReady().then(() => {

    mainWindow = new BrowserWindow({
        width: 1400,
        height: 900,
        icon: 'icon.ico',
        autoHideMenuBar: true
    });

    mainWindow.loadURL('http://10.58.1.103/login');

    mainWindow.webContents.openDevTools();

    mainWindow.on('closed', () => {
        mainWindow = null;
    });

});

app.on('window-all-closed', () => {
    if (process.platform !== 'darwin') {
        app.quit();
    }
});