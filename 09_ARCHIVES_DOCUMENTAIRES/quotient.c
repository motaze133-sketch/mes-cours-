#include <stdio.h>

int main() {
    int D,d, Q, R;
    printf("Entrez le dividende et le divisseur:");
    scanf("%d %d", &D,&d);

    if (d!=0){
        Q=D/d;
        R=D%d;

        printf("Quotien: %d , Reste: %d \n",Q,R);
    }else{
        printf("ERREUR : division par 0 impossible");
    }

    return 0;
}

