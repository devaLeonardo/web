#include <stdio.h>
#include <unistd.h>
#include <sys/types.h>

int main(){

	int idProc;

	idProc = fork();

	if(idProc == 0){
		printf("soy el proceso hijo 1: %d, mi proceso padre es: %d\n", getpid(), getppid());

		idProc = fork();

		if(idProc == 0){
			printf("soy el proceso hijo 2: %d, mi proceso padre es: %d\n", getpid(), getppid());

			idProc = fork();

			if(idProc == 0){
				printf("soy el proceso hijo 3: %d, mi proceso padre es: %d\n", getpid(), getppid());

				// PRIMERA RAMA
				idProc = fork();
				if(idProc == 0){
					printf("rama izquierda 1: %d padre: %d\n", getpid(), getppid());

					idProc = fork();
					if(idProc == 0){
						printf("rama izquierda 2: %d padre: %d\n", getpid(), getppid());

						idProc = fork();
						if(idProc == 0){
							printf("rama izquierda 3: %d padre: %d\n", getpid(), getppid());
						}
					}
				}
				else{

					// SEGUNDA RAMA
					idProc = fork();
					if(idProc == 0){
						printf("rama centro: %d padre: %d\n", getpid(), getppid());
					}
					else{

						// TERCERA RAMA
						idProc = fork();
						if(idProc == 0){
							printf("rama derecha 1: %d padre: %d\n", getpid(), getppid());

							idProc = fork();
							if(idProc == 0){
								printf("rama derecha 2: %d padre: %d\n", getpid(), getppid());

								idProc = fork();
								if(idProc == 0){
									printf("rama derecha 3: %d padre: %d\n", getpid(), getppid());
								}
							}
						}
					}
				}

			}
		}
	}

	return 0;
}




/*
 UTILIZANDO FOR
 
 
 
 
 
 
 #include <stdio.h>
#include <unistd.h>
#include <sys/wait.h>

int main(){

    int id;

    // cadena vertical
    for(int i=0;i<3;i++){

        id = fork();

        if(id==0){
            printf("nivel %d pid=%d padre=%d\n", i+1, getpid(), getppid());
        }
        else{
            wait(NULL);
            break;
        }

    }

    // el último proceso crea 3 ramas
    if(id==0){

        for(int i=0;i<3;i++){

            int rama = fork();

            if(rama==0){

                printf("rama %d pid=%d padre=%d\n", i+1, getpid(), getppid());

                // ramas largas
                if(i==0 || i==2){

                    for(int j=0;j<2;j++){
                        int extra=fork();

                        if(extra==0){
                            printf("extra rama %d pid=%d padre=%d\n", i+1, getpid(), getppid());
                        }
                        else{
                            wait(NULL);
                            break;
                        }
                    }

                }

                break;
            }

        }

    }

    return 0;
}


*/
