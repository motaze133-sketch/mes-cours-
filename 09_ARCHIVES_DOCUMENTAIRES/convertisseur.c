#include <stdio.h>

int main() {
    int choix;
    float tempera, resutat;

    printf("Choisir le sens de convertion : 1(c vers f); 2(f vers c)");
    scanf("%d" ,&choix);
    printf("Entrez la valeur:");
    scanf("%f" ,&tempera);

    if (choix==1){
        resutat=(tempera*9/5)+32;
        printf("Sa valeur en fahrenheit est  %f F \n",resutat);
    }else if (choix==2){
        resutat=(tempera-32)*5/9;
        printf("Sa valeur en celsius est %f C \n",resutat);
    }

    return 0;
}

