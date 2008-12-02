#include "menu.h"

int main(int argc, char *argv[])
{
    //Create Menu instance:
    Menu *box = new Menu;
    
    //Some initial variables:
    box->level = home;
    box->SetupCompleted = false;
    
    //Begin Menu:
    box->Welcome(box);
    
    //Ending Beacon Cache:
    delete box;
    system("PAUSE");
    return EXIT_SUCCESS;
}
