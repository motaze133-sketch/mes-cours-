#include <stdio.h>

int main() {
    int L, l, p, a;

    printf("Entrez la longueur et la largeur:");
    scanf("%d %d", &L, &l);

    p=2*(L+l);
    a=L*l;

    printf("Perimetre: %d  et aire: %d \n", p , a);

    return 0;
}
