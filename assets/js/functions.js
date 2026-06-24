// Script by Csoki
// 2021

const SERVERCOLOR = '#2776dc';
const moneyTypes = {
    'money': 'Készpénz',
    'bank': 'Banki egyenleg',
    'black_money': 'Piszkos pénz'
}

const getSteamData = async (steamid) => {
    const formData = new FormData()
    formData.append('steamid', steamid)

    const response = await fetch('/?page=ajax&function=steamData', {
        method: 'POST',
        mode: 'no-cors',
        cache: 'no-cache',
        headers: {
            'Accept': 'application/json',
            'Content-Type': 'application/json'
        },
        body: formData
    })

    const responseJson = await response.json()

    if (responseJson.error) {
        console.log(responseJson.error)
        return responseJson.error
    } else {
        return responseJson;
    }

    return 'Steam API call failed!'
}

const getServerPlayers = async () => {
    const response = await fetch('/inc/fivem/onlineplayers.php', {
        method: 'GET',
        mode: 'cors',
    })
        
    const responseJson = await response.json()
        
    responseJson.sort((a, b) => {
        return a.id > b.id
    })
        
    return responseJson
}

const isPlayerOnline = async (id) => {
    id = 'license:' + id 

    const players = await getServerPlayers()
    let isOnline = false
    
    players.map(elem => {
        if (elem.identifiers && elem.identifiers[1] == id) {
            isOnline = true
        }
    })

    return isOnline
}

const deleteVehicle = (vehicleData) => {
    bootbox.confirm({
        message: "Biztosan törölni szeretnéd a járművet? (Rendszám: " + (vehicleData['plate'] || "Ismeretlen") + ")",
        buttons: {
            confirm: {
                label: '<i class="fa fa-check"></i> Törlés',
                className: 'btn-danger'
            },
            cancel: {
                label: '<i class="fa fa-times"></i> Mégsem',
                className: 'btn-secondary'
            }
        },
        callback: function (result) {
            console.log('confirm Result: ', result)
            console.log('deleteVehicle')
            console.log('vehicleData: ', vehicleData)
            if (result) {
                alertify.success('Sikeres jármű törlés!')
            }
        }
    });
}

const deleteAllVehicle = (license) => {
    bootbox.confirm({
        message: "Biztosan törölni a játékos összes járművét?",
        buttons: {
            confirm: {
                label: '<i class="fa fa-check"></i> Törlés',
                className: 'btn-danger'
            },
            cancel: {
                label: '<i class="fa fa-times"></i> Mégsem',
                className: 'btn-secondary'
            }
        },
        callback: function (result) {
            console.log('confirm Result: ', result)
            console.log('deleteAllVehicle')
            console.log('fivem license: ', license)
            if (result) {
                alertify.success('Sikeresen törölted a járműveket!')
            }
        }
    });
}

const nameChange = (data) => {
    bootbox.prompt({
        title: 'Add meg a játékos karakterének új nevét, szóközzel elválasztva.',
        centerVertical: true,
        value: data.oldname,
        buttons: {
            confirm: {
                label: '<i class="fa fa-check"></i> Beállítás',
                className: 'btn-success'
            },
            cancel: {
                label: '<i class="fa fa-times"></i> Mégsem',
                className: 'btn-secondary'
            }
        },
        callback: function (result) {
            if (typeof result == 'string') {
                if (result.length == 0) {
                    alertify.warning('Nem írtál be semmit!')
                } else if (result == data.oldname) {
                    alertify.warning('Megadott név megegyezik a jelenlegivel!')
                } else {
                    console.log('change name to', result)
                    console.log(data)
                }
            }
        }
    })
}

const jobChange = async (data) => {
    let jobData = [];

    const response = await fetch('/inc/fivem/functions.php?func=jobs', {
        method: 'GET',
        mode: 'cors',
    })
    const fetchResult = await response.json()

    if (fetchResult.ok) {
        fetchResult.data.forEach(job => {
            if (job.grades) {
                job.grades.forEach(grade => {
                    jobData.push({
                        text: grade.label,
                        value: JSON.stringify({
                            jobname: job.jobdata.name,
                            grade: grade.grade
                        }),
                        group: job.jobdata.label
                    })
                })
            }
        })
    }

    bootbox.prompt({
        title: 'Válaszd ki a játékos új munkáját.',
        inputType: 'select',
        inputOptions: jobData,
        buttons: {
            cancel: {
                label: '<i class="fa fa-times"></i> Mégsem',
                className: 'btn-danger',
            },
            confirm: {
                label: '<i class="fa fa-check"></i> Beállítás',
                className: 'btn-info',
            }
        },
        
        callback: function (result) {
            if (result) {
                result = JSON.parse(result)

                console.log(result)
            }
        }
    })
}

const moneyChange = async (data) => {
    bootbox.prompt({
        title: 'Add meg a játékos új egyenlegét. (' + moneyTypes[data.typ] + ')',
        centerVertical: true,
        value: data.oldvalue,
        inputType: 'number',
        buttons: {
            confirm: {
                label: '<i class="fa fa-check"></i> Beállítás',
                className: 'btn-success'
            },
            cancel: {
                label: '<i class="fa fa-times"></i> Mégsem',
                className: 'btn-secondary'
            }
        },
        callback: function (result) {
            if (typeof result == 'string') {
                if (result == '') { result = 0 }

                console.log(result)
            }
        }
    })
}