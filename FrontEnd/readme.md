`Release on stage`

* under webuser account
* pm2 list
* pm2 delete 0 to kill the current process
* build locally with increased version
* pm2 start Server/prod-server.js -- --env stage --ver 0.0.16
* start for testing in dev command line: 
* node Server/prod-server.js --env=stage --ver=0.0.17




`Release on production`

* under webuser account
* pm2 list
* pm2 delete 0 to kill the current process
* build locally with increased version
* pm2 start Server/prod-server.js -- --env production --ver 0.0.16
* start for testing in dev command line:
* node Server/prod-server.js --env=production --ver=0.0.17

