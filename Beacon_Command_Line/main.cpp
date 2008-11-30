#include "main.h"
int main(int argc, char *argv[])
{
    welcome();
    while (true)
    {
          check_setup();
          lookup_command();
    }
    system("PAUSE");
    return 0;
}
