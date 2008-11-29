#include "main.h"
int main(int argc, char *argv[])
{
    string captured;
    bool exit = false;
    welcome();
    while (!exit) {
          captured = capture(captured);
          exit = check_phrase(captured);
    }
    system("PAUSE");
    return 0;
}


